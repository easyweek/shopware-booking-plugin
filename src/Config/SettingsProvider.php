<?php declare(strict_types=1);

namespace EasyWeek\Booking\Config;

use Psr\Log\LoggerInterface;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Reads and validates the plugin configuration; what is invalid is logged once and its output is switched off.
 */
final class SettingsProvider implements ResetInterface
{
    public const INVALID_LINK_MESSAGE = 'The booking link must start with https://, for example https://booking.easyweek.io/your-company.';

    /**
     * @var array<string, ChannelSettings|null>
     */
    private array $resolved = [];

    public function __construct(
        private readonly SystemConfigService $systemConfigService,
        private readonly LoggerInterface $logger,
        private readonly string $configDomain,
    ) {
    }

    /**
     * Null when it is unknown whether the visitor has to consent first: then nothing may load at all.
     */
    public function get(string $salesChannelId): ?ChannelSettings
    {
        if (!\array_key_exists($salesChannelId, $this->resolved)) {
            $this->resolved[$salesChannelId] = $this->resolve($salesChannelId);
        }

        return $this->resolved[$salesChannelId];
    }

    public function reset(): void
    {
        $this->resolved = [];
    }

    private function resolve(string $salesChannelId): ?ChannelSettings
    {
        $errors = [];

        $url = $this->read('bookingUrl', $salesChannelId);
        $link = null;
        // No link yet is the state after installation, not an error.
        if ($url !== null && $url !== '') {
            $link = \is_string($url) ? BookingLink::tryFrom($url) : null;
            if ($link === null) {
                $errors['bookingUrl'] = self::INVALID_LINK_MESSAGE;
            }
        }

        $requireConsent = $this->read('requireConsent', $salesChannelId);
        if (!\is_bool($requireConsent)) {
            $errors['requireConsent'] = 'Cookie consent must be switched on or off.';
        }

        $button = $this->button($salesChannelId, $errors);

        if ($errors !== []) {
            $this->logger->warning('EasyWeek Booking: the plugin configuration of this sales channel is invalid, the affected output is switched off.', [
                'salesChannelId' => $salesChannelId,
                'errors' => $errors,
                'bookingUrl' => $url,
            ]);
        }

        if (!\is_bool($requireConsent)) {
            return null;
        }

        $widgetOptions = null;
        if ($link !== null && $button !== false) {
            $widgetOptions = ['url' => $link->url, 'trigger' => '.' . ChannelSettings::TRIGGER_CLASS];
            if ($button !== null) {
                $widgetOptions['button'] = $button;
            }
        }

        return new ChannelSettings($link, $widgetOptions, $requireConsent);
    }

    /**
     * Null: the floating button is off. False: its settings are invalid, so the page gets no widget.
     *
     * @param array<string, string> $errors
     *
     * @return array{text: string, showText: bool, position: string, background?: string}|false|null
     */
    private function button(string $salesChannelId, array &$errors): array|false|null
    {
        $before = \count($errors);

        $floatingButton = $this->read('floatingButton', $salesChannelId);
        if (!\is_bool($floatingButton)) {
            $errors['floatingButton'] = 'Floating button must be switched on or off.';
        }

        $showText = $this->read('showText', $salesChannelId);
        if (!\is_bool($showText)) {
            $errors['showText'] = 'Show the text next to the icon must be switched on or off.';
        }

        $text = $this->read('buttonText', $salesChannelId);
        if (!\is_string($text) || trim($text) === '') {
            $errors['buttonText'] = 'The button text is empty.';
        }

        $position = $this->read('position', $salesChannelId);
        if ($position !== ChannelSettings::POSITION_RIGHT && $position !== ChannelSettings::POSITION_LEFT) {
            $errors['position'] = 'The button position must be right or left.';
        }

        $background = $this->read('buttonBackground', $salesChannelId);
        // Empty keeps the green of EasyWeek, so only a filled value has to be a colour.
        if ($background === '') {
            $background = null;
        }
        if ($background !== null && (!\is_string($background) || preg_match('/^#[0-9a-fA-F]{6}$/', $background) !== 1)) {
            $errors['buttonBackground'] = 'The button colour must be a hex colour such as #58B44B or empty.';
        }

        if (
            \count($errors) !== $before
            || !\is_bool($floatingButton)
            || !\is_bool($showText)
            || !\is_string($text)
            || !\is_string($position)
            || ($background !== null && !\is_string($background))
        ) {
            return false;
        }

        if (!$floatingButton) {
            return null;
        }

        $button = ['text' => $text, 'showText' => $showText, 'position' => $position];
        if ($background !== null) {
            $button['background'] = $background;
        }

        return $button;
    }

    private function read(string $name, string $salesChannelId): mixed
    {
        return $this->systemConfigService->get($this->configDomain . $name, $salesChannelId);
    }
}
