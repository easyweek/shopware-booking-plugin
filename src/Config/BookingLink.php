<?php declare(strict_types=1);

namespace EasyWeek\Booking\Config;

/**
 * An https booking link, for example https://booking.easyweek.io/your-company.
 */
final class BookingLink
{
    private function __construct(
        public readonly string $url,
        public readonly string $origin,
    ) {
    }

    public static function tryFrom(string $value): ?self
    {
        $url = trim($value);
        $parts = parse_url($url);

        if (!\is_array($parts) || !isset($parts['scheme'], $parts['host'])) {
            return null;
        }

        if (strtolower($parts['scheme']) !== 'https' || $parts['host'] === '') {
            return null;
        }

        return new self($url, 'https://' . $parts['host']);
    }

    /**
     * The loader lives on the same host as the booking link.
     */
    public function loaderUrl(): string
    {
        return $this->origin . '/widget.js';
    }
}
