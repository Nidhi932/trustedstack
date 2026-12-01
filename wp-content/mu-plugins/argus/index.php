<?php

/*
  Plugin Name: Argus
  Description: Argus is a plugin that checks the integrity of the WordPress installation and sends notifications to the users.
  Version: 1.0.0
  Author: hitesh.i, parab.r
*/

use TeamPE\Argus\Services;

require_once('vendor/autoload.php');

add_action('init', function () {
  $monitoring     = new Services\Monitoring();
  $integrityCheck = new Services\IntegrityCheck();
  $adminMenu = new Services\AdminMenu([
    $monitoring, 
    $integrityCheck
  ]);

  $services = [
    $adminMenu, 
    $monitoring, 
    $integrityCheck
  ];
  foreach ($services as $service) {
    if ($service instanceof Services\Contracts\Bootable) {
      $service->boot();
    }
  }
});
