<?php declare(strict_types=1);

namespace EasyWeek\Booking\Storefront;

use EasyWeek\Booking\Config\BookingLink;
use EasyWeek\Booking\Cookie\ConsentCookie;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * What the loader template prints: the loader script and, with options, the widget init call.
 */
final class LoaderView
{
    private function __construct(
        public readonly string $loaderUrl,
        public readonly ?string $optionsJson,
        public readonly ?string $consentJson,
    ) {
    }

    /**
     * @param array<string, mixed>|null $options null loads widget.js for embedded forms without creating the widget
     */
    public static function create(BookingLink $link, ?array $options, bool $requireConsent): self
    {
        $consentJson = null;
        if ($requireConsent) {
            $consentJson = self::encode([
                'cookie' => ConsentCookie::NAME,
                'maxAge' => ConsentCookie::EXPIRATION_DAYS * 86400,
                'loaderUrl' => $link->loaderUrl(),
                'options' => $options,
            ]);
        }

        return new self(
            $link->loaderUrl(),
            $options === null ? null : self::encode($options),
            $consentJson,
        );
    }

    /**
     * @param array<string, mixed> $value
     */
    private static function encode(array $value): string
    {
        // The HEX flags keep the JSON safe inside a script element.
        return json_encode($value, \JSON_THROW_ON_ERROR | JsonResponse::DEFAULT_ENCODING_OPTIONS);
    }
}
