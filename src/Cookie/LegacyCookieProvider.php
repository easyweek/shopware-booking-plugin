<?php declare(strict_types=1);

namespace EasyWeek\Booking\Cookie;

use EasyWeek\Booking\Config\SettingsProvider;
use Shopware\Core\PlatformRequest;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Storefront\Framework\Cookie\CookieProviderInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Cookie settings of Shopware before 6.7.3, which has no CookieGroupCollectEvent yet.
 */
final class LegacyCookieProvider implements CookieProviderInterface
{
    public function __construct(
        private readonly CookieProviderInterface $inner,
        private readonly SettingsProvider $settingsProvider,
        private readonly RequestStack $requestStack,
    ) {
    }

    /**
     * @return array<string|int, mixed>
     */
    public function getCookieGroups(): array
    {
        $groups = $this->inner->getCookieGroups();

        $context = $this->requestStack->getMainRequest()?->attributes->get(PlatformRequest::ATTRIBUTE_SALES_CHANNEL_CONTEXT_OBJECT);
        if (!$context instanceof SalesChannelContext) {
            return $groups;
        }

        $settings = $this->settingsProvider->get($context->getSalesChannelId());
        if ($settings === null || !$settings->requireConsent) {
            return $groups;
        }

        return $this->withConsentEntry($groups);
    }

    /**
     * @param array<string|int, mixed> $groups
     *
     * @return array<string|int, mixed>
     */
    private function withConsentEntry(array $groups): array
    {
        foreach ($groups as $key => $group) {
            if (!\is_array($group) || !isset($group['snippet_name']) || $group['snippet_name'] !== ConsentCookie::GROUP_COMFORT_FEATURES) {
                continue;
            }

            // The group may come without entries when another extension removed the entries of Shopware.
            $entries = [];
            if (isset($group['entries']) && \is_array($group['entries'])) {
                $entries = $group['entries'];
            }

            $entries[] = [
                'snippet_name' => ConsentCookie::SNIPPET_NAME,
                'snippet_description' => ConsentCookie::SNIPPET_DESCRIPTION,
                'cookie' => ConsentCookie::NAME,
                'value' => ConsentCookie::VALUE,
                'expiration' => (string) ConsentCookie::EXPIRATION_DAYS,
            ];
            $group['entries'] = $entries;
            $groups[$key] = $group;
        }

        return $groups;
    }
}
