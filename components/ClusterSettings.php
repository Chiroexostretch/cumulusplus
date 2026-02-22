<?php

namespace Initbiz\CumulusPlus\Components;

use Event;
use Initbiz\CumulusPlus\Classes\CombinedComponent;
use Initbiz\InitDry\Classes\PluginRegistrationManager;

class ClusterSettings extends CombinedComponent
{
    public function getCumulusComponents()
    {
        $pluginRegistrationManager = PluginRegistrationManager::instance();
        $components = $pluginRegistrationManager->runMethod('registerCumulusSettings');
        $settingsComponents = self::sortComponents($components);
        Event::fire('initbiz.cumulusplus.beforeSettingsRender', [&$settingsComponents]);
        return $settingsComponents;
    }

    public function componentDetails()
    {
        return [
            'name' => 'initbiz.cumulusplus::lang.components.cluster_settings.name',
            'description' => 'initbiz.cumulusplus::lang.components.cluster_settings.description'
        ];
    }

    public function onRun()
    {
        if ($this->property('injectAssets') === "1") {
            $this->addCss([
                "assets/css/settings.css",
            ]);

            $this->addJs([
                "assets/node_modules/masonry-layout/dist/masonry.pkgd.min.js",
                "assets/js/settings.js",
            ]);
        }

        $settingsComponents = $this->getCumulusComponents();
        $settingsComponents = $this->filterComponentsAndPrefix($settingsComponents);

        $byTabs = [];
        foreach ($settingsComponents as $name => $definition) {
            if (!array_key_exists('tab', $definition)) {
                $definition['tab'] = $name;
            }

            $byTabs[$definition['tab']][$name] = $definition;
        }

        $this->page['settingsComponents'] = $byTabs;
    }
}
