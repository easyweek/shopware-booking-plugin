<?php declare(strict_types=1);

namespace EasyWeek\Booking\Config;

/**
 * Validated plugin configuration of one sales channel.
 */
final class ChannelSettings
{
    public const POSITION_RIGHT = 'right';
    public const POSITION_LEFT = 'left';

    /**
     * Elements with this class open the booking form; the widget gets it as its "trigger" option.
     */
    public const TRIGGER_CLASS = 'easyweek-booking-button';

    /**
     * $widgetOptions are the options of new EasyWeekWidget(); null means the page gets no widget.
     *
     * @param BookingLink|null $link the saved booking link, null when it is empty or invalid
     * @param array{url: string, trigger: string, button?: array<string, bool|string>}|null $widgetOptions
     */
    public function __construct(
        public readonly ?BookingLink $link,
        public readonly ?array $widgetOptions,
        public readonly bool $requireConsent,
    ) {
    }
}
