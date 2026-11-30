<?php declare(strict_types=1);

namespace EasyWeek\Booking\Cms;

use EasyWeek\Booking\Config\BookingLink;
use EasyWeek\Booking\Config\SettingsProvider;
use EasyWeek\Booking\Storefront\LoaderView;
use EasyWeek\Booking\Storefront\PageOrigins;
use Psr\Log\LoggerInterface;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Cms\DataResolver\Element\AbstractCmsElementResolver;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;

/**
 * Validates the options of the "EasyWeek booking form" element; an invalid element shows nothing.
 */
class BookingElementResolver extends AbstractCmsElementResolver
{
    public const ELEMENT_TYPE = 'easyweek-booking';

    public function __construct(
        private readonly SettingsProvider $settingsProvider,
        private readonly PageOrigins $pageOrigins,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function getType(): string
    {
        return self::ELEMENT_TYPE;
    }

    public function collect(CmsSlotEntity $slot, ResolverContext $resolverContext): ?CriteriaCollection
    {
        return null;
    }

    public function enrich(CmsSlotEntity $slot, ResolverContext $resolverContext, ElementDataCollection $result): void
    {
        $settings = $this->settingsProvider->get($resolverContext->getSalesChannelContext()->getSalesChannelId());

        // Unknown whether consent is required: already logged by the provider, nothing may load.
        if ($settings === null) {
            return;
        }

        $errors = [];

        $url = $this->option($slot, 'url');
        $link = $settings->link;
        if ($url !== null && $url !== '') {
            $link = \is_string($url) ? BookingLink::tryFrom($url) : null;
            if ($link === null) {
                $errors['url'] = SettingsProvider::INVALID_LINK_MESSAGE;
            }
        }

        $type = $this->option($slot, 'type');
        $width = null;
        $height = null;
        $text = null;
        $title = null;

        if ($type === BookingElementStruct::TYPE_BUTTON) {
            $text = $this->text($this->option($slot, 'text'));
            if ($text === null) {
                $errors['text'] = 'The text of the booking link is empty.';
            }
        } elseif ($type === BookingElementStruct::TYPE_EMBED || $type === BookingElementStruct::TYPE_PAGE) {
            $title = $this->text($this->option($slot, 'title'));
            if ($title === null) {
                $errors['title'] = 'The title of the booking form is empty.';
            }
        } else {
            $errors['type'] = 'The type must be embed, page or button.';
        }

        if ($type === BookingElementStruct::TYPE_EMBED) {
            $width = $this->pixels($this->option($slot, 'width'));
            $height = $this->pixels($this->option($slot, 'height'));
            if ($width === null || $height === null) {
                $errors['size'] = 'Width and height must be numbers of pixels above zero.';
            }
        }

        if ($errors !== [] || !\is_string($type)) {
            $this->logger->warning('EasyWeek Booking shows nothing for a booking form element: its options are invalid.', [
                'cmsSlotId' => $slot->getId(),
                'errors' => $errors,
            ]);

            return;
        }

        // No link in the element and no valid one in the settings: nothing to show.
        if ($link === null) {
            return;
        }

        // The link the widget of the page opens; null when the page gets no widget.
        $widgetLink = $settings->widgetOptions !== null ? $settings->link : null;
        $loader = null;
        $opensWidget = false;

        if ($type === BookingElementStruct::TYPE_BUTTON) {
            // The widget opens the saved booking link only, so any other link stays an ordinary link.
            $opensWidget = $widgetLink !== null && $widgetLink->url === $link->url;
        } else {
            $this->pageOrigins->add($link->origin);

            // A page without the widget still needs the loader next to the form: the first form brings it.
            if ($widgetLink === null && $this->pageOrigins->claimLoader()) {
                $loader = LoaderView::create($link, null, $settings->requireConsent);
            }
        }

        $slot->setData(new BookingElementStruct(
            $type,
            $link->url,
            $width,
            $height,
            $text,
            $title,
            $opensWidget,
            $settings->requireConsent,
            $loader,
        ));
    }

    private function option(CmsSlotEntity $slot, string $name): mixed
    {
        return $slot->getFieldConfig()->get($name)?->getValue();
    }

    private function text(mixed $value): ?string
    {
        return \is_string($value) && trim($value) !== '' ? $value : null;
    }

    private function pixels(mixed $value): ?int
    {
        if (\is_string($value) && ctype_digit($value)) {
            $value = (int) $value;
        }

        return \is_int($value) && $value > 0 ? $value : null;
    }
}
