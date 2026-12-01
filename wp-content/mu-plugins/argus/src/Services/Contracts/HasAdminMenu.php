<?php

namespace TeamPE\Argus\Services\Contracts;

interface HasAdminMenu
{
    public function getMenuSettings();

    public function renderSubMenuPage();
}