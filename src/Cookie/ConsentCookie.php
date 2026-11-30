<?php declare(strict_types=1);

namespace EasyWeek\Booking\Cookie;

/**
 * The entry of the storefront cookie settings that allows the booking widget when consent is required.
 */
final class ConsentCookie
{
    public const NAME = 'easyweek-booking';
    public const VALUE = '1';
    public const EXPIRATION_DAYS = 30;
    public const SNIPPET_NAME = 'easyweek-booking.cookie.name';
    public const SNIPPET_DESCRIPTION = 'easyweek-booking.cookie.description';
    public const GROUP_COMFORT_FEATURES = 'cookie.groupComfortFeatures';

    private function __construct()
    {
    }
}
