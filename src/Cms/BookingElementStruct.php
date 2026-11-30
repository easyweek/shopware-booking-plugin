<?php declare(strict_types=1);

namespace EasyWeek\Booking\Cms;

use EasyWeek\Booking\Storefront\LoaderView;
use Shopware\Core\Framework\Struct\Struct;

/**
 * Data of one "EasyWeek booking form" element, ready for the storefront template.
 */
class BookingElementStruct extends Struct
{
    public const TYPE_EMBED = 'embed';
    public const TYPE_PAGE = 'page';
    public const TYPE_BUTTON = 'button';

    /**
     * @param int|null $width set for the type embed
     * @param int|null $height set for the type embed
     * @param string|null $text set for the type button
     * @param string|null $title set for the types embed and page
     * @param bool $opensWidget type button: a click opens the booking form of the page instead of following the link
     * @param LoaderView|null $loader set on the one element that prints the loader because the page has no widget
     */
    public function __construct(
        protected string $type,
        protected string $url,
        protected ?int $width,
        protected ?int $height,
        protected ?string $text,
        protected ?string $title,
        protected bool $opensWidget,
        protected bool $requireConsent,
        protected ?LoaderView $loader,
    ) {
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getWidth(): ?int
    {
        return $this->width;
    }

    public function getHeight(): ?int
    {
        return $this->height;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function isOpensWidget(): bool
    {
        return $this->opensWidget;
    }

    public function isRequireConsent(): bool
    {
        return $this->requireConsent;
    }

    public function getLoader(): ?LoaderView
    {
        return $this->loader;
    }

    public function getApiAlias(): string
    {
        return 'easyweek_booking_element';
    }
}
