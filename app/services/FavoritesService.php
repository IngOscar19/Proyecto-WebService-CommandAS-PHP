<?php

namespace App\services;

use Config\database\Methods as db;

class FavoritesService
{
    // Obtener lista
    public static function getFavorites($idUser)
    {
        $query = (object)[
            "query" => "SELECT p.*, c.name as category_name 
                        FROM products p
                        INNER JOIN favorites f ON p.idproducts = f.products_idproducts
                        INNER JOIN category c ON p.category_idcategory = c.idcategory
                        WHERE f.users_idusers = ? AND p.active = 1",
            "params" => [$idUser]
        ];
        return db::query($query);
    }

    // Agregar (Usa UUID como se ve en tu imagen)
    public static function add($idUser, $idProduct)
    {
        $query = (object)[
            "query" => "INSERT INTO favorites (idfavorites, users_idusers, products_idproducts) VALUES (UUID(), ?, ?)",
            "params" => [$idUser, $idProduct]
        ];
        return db::query($query);
    }

    // Eliminar
    public static function remove($idUser, $idProduct)
    {
        $query = (object)[
            "query" => "DELETE FROM favorites WHERE users_idusers = ? AND products_idproducts = ?",
            "params" => [$idUser, $idProduct]
        ];
        return db::query($query);
    }

    // (Opcional) Verificar existencia
    public static function checkIsFavorite($idUser, $idProduct)
    {
        $query = (object)[
            "query" => "SELECT idfavorites FROM favorites WHERE users_idusers = ? AND products_idproducts = ?",
            "params" => [$idUser, $idProduct]
        ];
        return db::query_one($query); 
    }
}
?>