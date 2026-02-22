<?php
    return [
        'plugin' => [
            'name' => 'CumulusPlus',
            'description' => 'OctoberCMS plugin extending functions of CumulusCore',
        ],
        'components' => [
            'update_cluster' => [
                'name' => 'Update cluster',
                'description' => 'Component rendering form to update cluster info',
            ],
            'cluster_settings' => [
                'name' => 'Cluster settings',
                'description' => 'Component rendering cluster\'s settings page',
            ],
            'cluster_dashboard' => [
                'name' => 'Cluster dashboard',
                'description' => 'Component rendering cluster\'s dashboard page',
                'add_item_button' => 'Add widget',
                'widget_dropdown_id' => 'Widget dropdown ID',
                'widget_dropdown_id_desc' => 'ID of the parent div for dropdown options',
            ],
            'inject_assets' => [
                'name' => 'Inject assets',
                'description' => 'Load gridstack.min.css, lodash.min.js, gridstack.min.js and gridstack.jQueryUI.js'
            ],
            'welcome_message' => [
                'title'  => 'Welcome message',
                'header' => 'Good to see you again!',
            ],
            'hide_component_property' => 'Hide component',
        ],
        'features' => [
            'cluster_settings' => 'Cluster settings',
            'cluster_settings_desc' => 'Cluster can manage its settings',
        ],
        'settings' => [
            'heading' => 'System settings',
            'general_tab' => 'General settings',
            'upload_new_logo' => 'Upload new logo',
            'cluster_name' => 'Cluster name',
            'cluster_username' => 'Cluster username',
            'cluster_tax_number' => 'Tax ID number',
            'cluster_thoroughfare' => 'Address line',
            'cluster_postal_code' => 'Postal code',
            'cluster_city' => 'City',
            'cluster_country' => 'Country',
            'cluster_phone' => 'Phone number',
            'cluster_account_number' => 'Bank account number',
            'cluster_email' => 'Cluster E-mail address',
            'cluster_description' => 'Description',
            'save_button' => 'Save'
        ],
        'update' => [
            'saving_succeed' => 'Updating succeeds',
            'username_unique' => 'Username unique',
            'username_not_unique' => 'Username must be unique',
        ],
    ];
