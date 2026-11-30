<?php declare(strict_types=1);

namespace EasyWeek\Booking;

use Doctrine\DBAL\Connection;
use EasyWeek\Booking\Cms\BookingElementResolver;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * The class name is the technical name of the plugin; composer.json points to it in "shopware-plugin-class".
 */
class EasyWeekBooking extends Plugin
{
    public const PARAMETER_CONFIG_DOMAIN = 'easyweek_booking.config_domain';
    public const PARAMETER_LOG_NAME = 'easyweek_booking.log_name';

    private const EMPTY_TEXT_ELEMENT = '{"content":{"source":"static","value":""},"verticalAlign":{"source":"static","value":null}}';

    public function build(ContainerBuilder $container): void
    {
        // Both follow the technical name, so a renamed plugin class needs no other change.
        $container->setParameter(self::PARAMETER_CONFIG_DOMAIN, $this->getName() . '.config.');
        $container->setParameter(self::PARAMETER_LOG_NAME, $this->getName());

        parent::build($container);

        $this->buildDefaultConfig($container);
    }

    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);

        // Shopware deletes the settings of config.xml itself; the CMS content of the plugin is ours to remove.
        if ($uninstallContext->keepUserData()) {
            return;
        }

        $connection = $this->container?->get(Connection::class);
        if (!$connection instanceof Connection) {
            throw new \RuntimeException('The database connection is required to remove the EasyWeek booking form elements.');
        }

        $type = ['type' => BookingElementResolver::ELEMENT_TYPE];
        $connection->executeStatement('DELETE FROM `cms_block` WHERE `type` = :type', $type);

        // A slot of another block cannot stay empty: the element becomes an empty text element.
        $connection->executeStatement(
            'UPDATE `cms_slot_translation` SET `config` = :config
             WHERE `cms_slot_id` IN (SELECT `id` FROM `cms_slot` WHERE `type` = :type)',
            $type + ['config' => self::EMPTY_TEXT_ELEMENT]
        );
        $connection->executeStatement('UPDATE `cms_slot` SET `type` = \'text\' WHERE `type` = :type', $type);
    }
}
