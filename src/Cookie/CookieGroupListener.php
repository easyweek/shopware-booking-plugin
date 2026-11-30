<?php declare(strict_types=1);

namespace EasyWeek\Booking\Cookie;

use EasyWeek\Booking\Config\SettingsProvider;
use Shopware\Core\Content\Cookie\Event\CookieGroupCollectEvent;
use Shopware\Core\Content\Cookie\Struct\CookieEntry;
use Shopware\Core\Content\Cookie\Struct\CookieEntryCollection;

/**
 * Cookie settings of Shopware 6.7.3 and newer.
 */
final class CookieGroupListener
{
    public function __construct(private readonly SettingsProvider $settingsProvider)
    {
    }

    public function __invoke(CookieGroupCollectEvent $event): void
    {
        $settings = $this->settingsProvider->get($event->getSalesChannelContext()->getSalesChannelId());
        if ($settings === null || !$settings->requireConsent) {
            return;
        }

        $group = $event->cookieGroupCollection->get(ConsentCookie::GROUP_COMFORT_FEATURES);
        if ($group === null) {
            return;
        }

        $entries = $group->getEntries();
        if ($entries === null) {
            $entries = new CookieEntryCollection();
            $group->setEntries($entries);
        }

        $entry = new CookieEntry(ConsentCookie::NAME);
        $entry->name = ConsentCookie::SNIPPET_NAME;
        $entry->description = ConsentCookie::SNIPPET_DESCRIPTION;
        $entry->value = ConsentCookie::VALUE;
        $entry->expiration = ConsentCookie::EXPIRATION_DAYS;

        $entries->add($entry);
    }
}
