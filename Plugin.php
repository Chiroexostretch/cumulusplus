<?php

namespace Initbiz\CumulusPlus;

use System\Classes\PluginBase;

/**
 * CumulusPlus Plugin Information File
 */
class Plugin extends PluginBase
{
    public $require = [
        'Initbiz.CumulusCore',
    ];

    public function registerComponents()
    {
        return [
            'Initbiz\CumulusPlus\Components\UpdateCluster'     =>  'updateCluster',
            'Initbiz\CumulusPlus\Components\ClusterDashboard'  =>  'clusterDashboard',
            'Initbiz\CumulusPlus\Components\ClusterSettings'   =>  'clusterSettings',
            'Initbiz\CumulusPlus\Components\WelcomeMessage'    =>  'welcomeMessage'
        ];
    }

    public function registerCumulusDashboards()
    {
        return [
            'welcomeMessage' => [
                'height'      => 1,
                'width'       => 5,
                'order'       => 10,
                'title'       => 'initbiz.cumulusplus::lang.components.welcome_message.title'
            ],
        ];
    }

    public function registerCumulusSettings()
    {
        return [
            'updateCluster' => [
                'tab'         => 'initbiz.cumulusplus::lang.settings.general_tab',
                'permissions' => 'initbiz.cumulusplus.cluster_settings',
                'order'       => 100,
            ]
        ];
    }

    public function registerCumulusFeatures()
    {
        return [
            'initbiz.cumulusplus.cluster_settings' => [
                'name' => 'initbiz.cumulusplus::lang.features.cluster_settings',
                'description' => 'initbiz.cumulusplus::lang.features.cluster_settings_desc',
            ],
        ];
    }
}
