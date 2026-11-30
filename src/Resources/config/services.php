<?php declare(strict_types=1);

use EasyWeek\Booking\Cms\BookingElementResolver;
use EasyWeek\Booking\Config\SettingsProvider;
use EasyWeek\Booking\Cookie\CookieGroupListener;
use EasyWeek\Booking\Cookie\LegacyCookieProvider;
use EasyWeek\Booking\Csp\CspSubscriber;
use EasyWeek\Booking\EasyWeekBooking;
use EasyWeek\Booking\Storefront\BookingTwigExtension;
use EasyWeek\Booking\Storefront\PageOrigins;
use Shopware\Core\Content\Cookie\Event\CookieGroupCollectEvent;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Shopware\Storefront\Framework\Cookie\CookieProviderInterface;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\param;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services();

    $services->set(PageOrigins::class)
        ->tag('kernel.reset', ['method' => 'reset']);

    $services->set(SettingsProvider::class)
        ->args([
            service(SystemConfigService::class),
            service('monolog.logger.easyweek_booking'),
            param(EasyWeekBooking::PARAMETER_CONFIG_DOMAIN),
        ])
        ->tag('kernel.reset', ['method' => 'reset']);

    $services->set(BookingTwigExtension::class)
        ->args([
            service(SettingsProvider::class),
            service(PageOrigins::class),
        ])
        ->tag('twig.extension');

    $services->set(CspSubscriber::class)
        ->args([
            service(PageOrigins::class),
        ])
        ->tag('kernel.event_subscriber');

    $services->set(BookingElementResolver::class)
        ->args([
            service(SettingsProvider::class),
            service(PageOrigins::class),
            service('monolog.logger.easyweek_booking'),
        ])
        ->tag('shopware.cms.data_resolver');

    // Shopware 6.7.3 replaced the cookie provider interface by an event; each version gets its own way.
    if (class_exists(CookieGroupCollectEvent::class)) {
        $services->set(CookieGroupListener::class)
            ->args([
                service(SettingsProvider::class),
            ])
            ->tag('kernel.event_listener', ['event' => CookieGroupCollectEvent::class]);
    } else {
        $services->set(LegacyCookieProvider::class)
            ->decorate(CookieProviderInterface::class)
            ->args([
                service('.inner'),
                service(SettingsProvider::class),
                service('request_stack'),
            ]);
    }
};
