<?php

namespace App\controllers;

use App\models\FavoritesModel;
use Config\utils\CustomException as exc;

class FavoritesController
{
    // Obtener lista
    public function getFavorites($data)
    {
        if (!isset($data->idusers)) {
            echo json_encode(['error' => true, 'msg' => 'Falta el ID de usuario']);
            return;
        }
        echo json_encode(FavoritesModel::getFavorites($data->idusers));
    }

    // Agregar o Quitar (Toggle)
    public function toggle($data)
    {
        if (!isset($data->idusers) || !isset($data->idproducts)) {
            echo json_encode(['error' => true, 'msg' => 'Faltan datos (usuario o producto)']);
            return;
        }
        echo json_encode(FavoritesModel::toggleFavorite($data->idusers, $data->idproducts));
    }
}
?>