<?php

namespace TeamPE\Argus\Services;

use TeamPE\Argus\Services\Contracts\Bootable;

class AdminMenu implements Bootable
{

    public function __construct(protected array $servicesHavingAdminSubMenu) {}

    public function boot()
    {
        add_action('admin_menu', [$this, 'registerMenus']);
    }

    public function registerMenus()
    {
        add_menu_page(
            'Argus',
            'Argus',
            'manage_options',
            'argus-monitoring',
            [$this, 'renderMainPage'],
            'dashicons-analytics',
            6
        );

        foreach ($this->servicesHavingAdminSubMenu as $service) {
            if ($service instanceof Contracts\HasAdminMenu) {
                $menuSettings = $service->getMenuSettings();
                $submenuSlug = !empty($menuSettings['slug'])
                    ? (string) $menuSettings['slug']
                    : 'argus-' . sanitize_title($menuSettings['name']);

                add_submenu_page(
                    'argus-monitoring',
                    $menuSettings['name'],
                    $menuSettings['name'],
                    'manage_options',
                    $submenuSlug,
                    [$service, 'renderSubMenuPage']
                );
            }
        }
    }

    public function renderMainPage()
    {
        echo '<div class="wrap"><h1>Argus</h1></div>';
    }
}
