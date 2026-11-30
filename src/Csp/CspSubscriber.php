<?php declare(strict_types=1);

namespace EasyWeek\Booking\Csp;

use EasyWeek\Booking\Storefront\PageOrigins;
use Shopware\Core\PlatformRequest;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Allows the booking host in the storefront CSP that Shopware builds from shopware.security.csp_templates.
 */
final class CspSubscriber implements EventSubscriberInterface
{
    private const HEADER = 'Content-Security-Policy';
    private const STOREFRONT_SCOPE = 'storefront';

    public function __construct(private readonly PageOrigins $pageOrigins)
    {
    }

    public static function getSubscribedEvents(): array
    {
        // Shopware sets the header in its own response listener at priority 0.
        return [KernelEvents::RESPONSE => ['onResponse', -10]];
    }

    public function onResponse(ResponseEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $scopes = $event->getRequest()->attributes->get(PlatformRequest::ATTRIBUTE_ROUTE_SCOPE);
        if (!\is_array($scopes) || !\in_array(self::STOREFRONT_SCOPE, $scopes, true)) {
            return;
        }

        $origins = $this->pageOrigins->all();
        $policy = $event->getResponse()->headers->get(self::HEADER);
        if ($origins === [] || $policy === null || trim($policy) === '') {
            return;
        }

        $event->getResponse()->headers->set(self::HEADER, ContentSecurityPolicy::allow($policy, $origins));
    }
}
