<?php

namespace App\models;

use App\services\MenuService;

class MenuModel{
    public static function viewIngredients() {
        $service = new MenuService();
        return $service->viewIngredients();
    }
}

?>