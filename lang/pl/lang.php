<?php
    return [
        'plugin' => [
            'name' => 'CumulusPlus',
            'description' => 'Plugin OctoberCMSa rozszerzający plugin CumulusCore',
        ],
        'components' => [
            'update_cluster' => [
                'name' => 'Aktualizuj klaster',
                'description' => 'Komponent służący do aktualizacji danych klastra',
            ],
            'cluster_settings' => [
                'name' => 'Ustawienia klastra',
                'description' => 'Komponent wyświetlający stronę ustawień klastra',
            ],
            'cluster_dashboard' => [
                'name' => 'Panel powitalny klastra',
                'description' => 'Komponent wyświetlający stronę panelu powitalnego klastra',
                'add_item_button' => 'Dodaj widżet'
            ],
            'inject_assets' => [
                'name' => 'Dołącz dodatkowe biblioteki',
                'description' => 'Dołącz gridstack.min.css, lodash.min.js, gridstack.min.js oraz gridstack.jQueryUI.js'
            ],
            'welcome_message' => [
                'title'  => 'Wiadomość powitalna',
                'header' => 'Dobrze znów Cię widzieć!',
            ],
        ],
        'settings' => [
            'heading' => 'Ustawienia systemu',
            'general_tab' => 'Ustawienia ogólne',
            'upload_new_logo' => 'Wgraj nowe logo',
            'cluster_name' => 'Nazwa klastra',
            'cluster_username' => 'Nazwa użytkownika',
            'cluster_tax_number' => 'Numer NIP',
            'cluster_thoroughfare' => 'Adres',
            'cluster_postal_code' => 'Kod pocztowy',
            'cluster_city' => 'Miasto',
            'cluster_country' => 'Państwo',
            'cluster_phone' => 'Numer telefonu',
            'cluster_account_number' => 'Numer konta bankowego',
            'cluster_email' => 'Adres e-mail klastra',
            'cluster_description' => 'Opis',
            'save_button' => 'Zapisz'
        ],
        'update' => [
            'saving_succeed' => 'Pomyślnie zaktualizowano',
            'username_unique' => 'Nazwa użytkownika unikalna',
            'username_not_unique' => 'Nazwa użytkownika zajęta',
        ],
    ];
