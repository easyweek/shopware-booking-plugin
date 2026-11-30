<?php declare(strict_types=1);

namespace EasyWeek\Booking\Storefront;

use EasyWeek\Booking\Config\SettingsProvider;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Gives the storefront base template the widget of the sales channel, asked for only where a full page is rendered.
 */
final class BookingTwigExtension extends AbstractExtension
{
    public function __construct(
        private readonly SettingsProvider $settingsProvider,
        private readonly PageOrigins $pageOrigins,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('easyweek_booking_loader', $this->loader(...), ['needs_context' => true]),
        ];
    }

    /**
     * @param array<string, mixed> $twigContext
     */
    public function loader(array $twigContext): ?LoaderView
    {
        if (!isset($twigContext['context']) || !$twigContext['context'] instanceof SalesChannelContext) {
            return null;
        }

        $settings = $this->settingsProvider->get($twigContext['context']->getSalesChannelId());
        if ($settings === null || $settings->link === null || $settings->widgetOptions === null) {
            return null;
        }

        $this->pageOrigins->add($settings->link->origin);

        return LoaderView::create($settings->link, $settings->widgetOptions, $settings->requireConsent);
    }
}
