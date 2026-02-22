<?php

namespace Initbiz\CumulusPlus\Classes;

use Lang;
use Cms\Classes\ComponentBase;
use Cms\Classes\ComponentManager;
use Initbiz\CumulusCore\Classes\Helpers;

abstract class CombinedComponent extends ComponentBase
{
    use \Initbiz\CumulusCore\Traits\CumulusComponentProperties;

    public $cumulusProperties;

    public function init()
    {
        $cumulusComponents = $this->getCumulusComponents();

        foreach ($cumulusComponents as $name => $definition) {
            $properties = $this->getPropertiesForCombined($name);
            if (empty($properties['hiddenComponent']) || $properties['hiddenComponent'] == 1) {
                $componentAlias = $this->alias . studly_case($name);
                $this->addComponent($name, $componentAlias, $properties);
            }
        }
    }

    public function defineProperties()
    {
        $prefixedProperties = [];

        $componentManager = ComponentManager::instance();
        $cumulusComponents = $this->getCumulusComponents();
        foreach ($cumulusComponents as $name => $definition) {
            $componentClass = $componentManager->resolve($name);
            $component = new $componentClass($this->page);

            $group = Lang::get($component->componentDetails()['name']);

            $prefixedProperties[$name . '-hiddenComponent'] = [
                'title' => 'initbiz.cumulusplus::lang.components.hide_component_property',
                'type' => 'checkbox',
                'group' => $group,
            ];

            foreach ($component->defineProperties() as $k => $v) {
                $prefixedProperties[$name . '-' . $k] = $v;
                $prefixedProperties[$name . '-' . $k]['group'] = $group;

                $methodName = 'get' . $k . 'Options';
                if (method_exists($component, $methodName)) {
                    $prefixedProperties[$name . '-' . $k]['options'] = $component->$methodName();
                }
            }

            $this->cumulusProperties[$name] = $component->properties;
        }

        $injectAssets =
            [
                'injectAssets' => [
                    'title'       => 'initbiz.cumulusplus::lang.components.inject_assets.name',
                    'description' => 'initbiz.cumulusplus::lang.components.inject_assets.description',
                    'type'        => 'checkbox',
                    'default'     => "1",
                ]
            ];

        return $this->defineClusterUniq() + $prefixedProperties + $injectAssets;
    }

    /**
     * Get properties from page for the component in combined component
     *
     * @param string $key
     * @return void
     */
    public function getPropertiesForCombined($key)
    {
        $returnArray = [];

        foreach ($this->properties as $prefixedPropertyName => $propertyDef) {
            $splitArray = explode('-', $prefixedPropertyName);
            $componentName = $splitArray[0];
            $propertyName = substr($prefixedPropertyName, strlen($componentName) + 1);

            if ($splitArray[0] === $key) {
                $returnArray[$propertyName] = $propertyDef;
            }
        }

        return $returnArray;
    }

    /**
     * Filter components by "hide component" in the parent
     * and prefix their aliases with the parent alias
     *
     * @param array $components
     * @return array
     */
    protected function filterComponentsAndPrefix($components)
    {
        $cluster = Helpers::getCluster();

        $filtered = [];
        foreach ($components as $name => $definition) {
            $properties = $this->getPropertiesForCombined($name);

            if (isset($properties['hiddenComponent']) && $properties['hiddenComponent'] == 1) {
                continue;
            }

            $newComponentAlias = $this->alias . studly_case($name);

            // If no permissions specified then we assume default - for all
            if (!array_key_exists('permissions', $definition)) {
                $filtered[$newComponentAlias] = $definition;
                continue;
            }

            if ($cluster->canEnterAnyFeature($definition['permissions'])) {
                $filtered[$newComponentAlias] = $definition;
            }
        }

        return $filtered;
    }

    protected function sortComponents($components, $order = 'asc')
    {
        foreach ($components as &$component) {
            if (!isset($component['order'])) {
                $component['order'] = 500;
            };
        }

        if ($order == 'desc') {
            uasort($components, function ($a, $b) {
                return $b['order'] <=> $a['order'];
            });
        } else {
            uasort($components, function ($a, $b) {
                return $a['order'] <=> $b['order'];
            });
        }

        return $components;
    }
}
