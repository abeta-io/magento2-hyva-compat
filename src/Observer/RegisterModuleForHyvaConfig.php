<?php declare(strict_types=1);

namespace Abeta\HyvaPunchOut\Observer;

use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\Component\ComponentRegistrarInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Add this module to app/etc/hyva-themes.json ("bin/magento hyva:config:generate"), so the
 * Tailwind build of the theme includes the classes used in its templates.
 *
 * This replaces the registration through Hyva_CompatModuleFallback; the event is dispatched
 * by the Hyvä theme module itself.
 */
class RegisterModuleForHyvaConfig implements ObserverInterface
{
    private const MODULE_NAME = 'Abeta_HyvaPunchOut';

    private ComponentRegistrarInterface $componentRegistrar;

    public function __construct(ComponentRegistrarInterface $componentRegistrar)
    {
        $this->componentRegistrar = $componentRegistrar;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $config = $observer->getData('config');
        $path = (string)$this->componentRegistrar->getPath(ComponentRegistrar::MODULE, self::MODULE_NAME);

        // Paths in hyva-themes.json are relative to the Magento root.
        if (!$config instanceof DataObject || $path === '' || strpos($path, BP) !== 0) {
            return;
        }

        $extensions = $config->hasData('extensions') ? (array)$config->getData('extensions') : [];
        $extensions[] = ['src' => substr($path, strlen(BP) + 1)];
        $config->setData('extensions', $extensions);
    }
}
