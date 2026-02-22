<?php

namespace Initbiz\CumulusPlus\Components;

use Lang;
use Event;
use Initbiz\CumulusPlus\Models\UserPreference;
use Initbiz\CumulusPlus\Classes\CombinedComponent;
use Initbiz\InitDry\Classes\PluginRegistrationManager;

class ClusterDashboard extends CombinedComponent
{
    /**
     * Components to be rendered on the dashboard
     *
     * @var array
     */
    public $visibleComponents;

    /**
     * Components to be rendered as hidden and in the "show widget" dropdown
     *
     * @var array
     */
    public $hiddenComponents;

    // Local cache to optimize code
    protected $dashboardComponentsDefs;

    public function getCumulusComponents()
    {
        return $this->getDashboardComponentsDefs();
    }

    public function componentDetails()
    {
        return [
            'name' => 'initbiz.cumulusplus::lang.components.cluster_dashboard.name',
            'description' => 'initbiz.cumulusplus::lang.components.cluster_dashboard.description'
        ];
    }

    public function defineProperties()
    {
        $properties = [
            'widgetDropdownId' => [
                'title'       => 'initbiz.cumulusplus::lang.components.cluster_dashboard.widget_dropdown_id',
                'description' => 'initbiz.cumulusplus::lang.components.cluster_dashboard.widget_dropdown_id_desc',
                'type'        => 'text',
                'default'     => 'add-components-wrapper'
            ],
        ];

        return $properties + parent::defineProperties();
    }

    public function onRun()
    {
        if ($this->property('injectAssets') === "1") {
            $this->addCss([
                "assets/node_modules/gridstack/dist/gridstack.css",
                "assets/css/dashboard.css",
            ]);

            $this->addJs([
                "assets/node_modules/gridstack/dist/gridstack-h5.js",
                "assets/js/dashboard.js",
            ]);
        }

        $this->makeComponents();
    }

    public function onDashboardLayoutUpdate()
    {
        $value = json_decode(trim(stripslashes(post('dashboardlayout')), "\"\""));
        UserPreference::setWithCluster('dashboard-layout', $value);

        $this->makeComponents();

        $widgetDropDownId = '#' . $this->property('widgetDropdownId');
        return [
            $widgetDropDownId => $this->renderPartial('@dropdown', [
                'components' => $this->hiddenComponents
            ]),
        ];
    }

    /**
     * Make the list of dashboard components, filter them by cluster features
     * order them, and customize to fit user's preferences if set
     *
     * @return array
     */
    public function makeComponents()
    {
        $dashboardComponentsDefs = $this->getDashboardComponentsDefs();
        $dashboardComponentsDefs = $this->filterComponentsAndPrefix($dashboardComponentsDefs);
        $dashboardComponentsDefs = $this->applyUserPreferencesOnComponentsDefs($dashboardComponentsDefs);

        $hiddenComponents = [];
        $visibleComponents = [];
        foreach ($dashboardComponentsDefs as $componentAlias => $def) {
            if ($def['hidden'] === true) {
                $hiddenComponents[$componentAlias] = $def;
            } else {
                $visibleComponents[$componentAlias] = $def;
            }
        }

        $this->hiddenComponents = $hiddenComponents;
        $this->visibleComponents = $visibleComponents;
    }

    /**
     * Parse provided components and apply user preferences on them
     *
     * @param array $components
     * @return array
     */
    public function applyUserPreferencesOnComponentsDefs($components)
    {
        $userDashboardPreferences = UserPreference::getWithCluster('dashboard-layout') ?? [];

        $appliedComponentsDefs = [];
        foreach ($components as $componentAlias => $componentDefinition) {
            $currentUserPreference = [];
            foreach ($userDashboardPreferences as $userPreference) {
                if (isset($userPreference['id']) && $userPreference['id'] === $componentAlias) {
                    $currentUserPreference = $userPreference;
                    break;
                }
            }

            $definition = [
                'id'       => $componentAlias,
                'width'    => $currentUserPreference['width'] ?? $componentDefinition['width'] ?? 4,
                'height'   => $currentUserPreference['height'] ?? $componentDefinition['height'] ?? 4,
                'position' => $currentUserPreference['position'] ?? $componentDefinition['position'] ?? 'auto',
                'hidden'   => $currentUserPreference['hidden'] ?? $componentDefinition['hidden'] ?? false,
                'x'        => $currentUserPreference['x'] ?? $componentDefinition['x'] ?? 0,
                'y'        => $currentUserPreference['y'] ?? $componentDefinition['y'] ?? 0,
                'title'    => Lang::get($currentUserPreference['title'] ?? $componentDefinition['title'] ?? $componentAlias),
            ];

            $appliedComponentsDefs[$componentAlias] = $definition;
        }

        return $appliedComponentsDefs;
    }

    // Helpers

    /**
     * Get definition for a single component, using its full alias (with parent alias)
     * It's used in the frontend to get nice label and definitions if needed
     *
     * @param string $componentAlias
     * @return array
     */
    public function getComponentDefinition($componentAlias)
    {
        $dashboardComponentsDefs = $this->getDashboardComponentsDefs();
        $componentAlias = camel_case(str_replace($this->alias, "", $componentAlias));
        return $dashboardComponentsDefs[$componentAlias];
    }

    /**
     * Get dashboard components definitions from plugin registration file
     *
     * @return array
     */
    protected function getDashboardComponentsDefs()
    {
        if ($this->dashboardComponentsDefs) {
            return $this->dashboardComponentsDefs;
        }

        $pluginRegistrationManager = PluginRegistrationManager::instance();
        $components = $pluginRegistrationManager->runMethod('registerCumulusDashboards');
        $dashboardComponentsDefs = self::sortComponents($components, "desc");
        Event::fire('initbiz.cumulusplus.beforeDashboardRender', [&$dashboardComponentsDefs]);
        return $this->dashboardComponentsDefs = $dashboardComponentsDefs;
    }
}
