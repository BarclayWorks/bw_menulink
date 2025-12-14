<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Fields.BwMenulink
 *
 * @copyright   (C) 2025 Barclay.Works Ltd. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\FormHelper;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Bw\Plugin\Fields\BwMenulink\Extension\Bwmenulink;

return new class () implements ServiceProviderInterface {
    /**
     * Registers the service provider with a DI container.
     *
     * @param   Container  $container  The DI container.
     *
     * @return  void
     */
    public function register(Container $container): void
    {
        // Register our custom field type namespace
        FormHelper::addFieldPrefix('Bw\\Plugin\\Fields\\BwMenulink\\Field');

        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $dispatcher = $container->get(DispatcherInterface::class);
                $pluginConfig = PluginHelper::getPlugin('fields', 'bw_menulink');

                $plugin = new Bwmenulink(
                    $dispatcher,
                    (array) $pluginConfig
                );
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
