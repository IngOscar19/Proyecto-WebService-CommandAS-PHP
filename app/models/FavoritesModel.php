<?php

namespace App\models;

use App\services\FavoritesService;

class FavoritesModel
{
    public static function getFavorites($idUser)
    {
        return FavoritesService::getFavorites($idUser);
    }

    public static function toggleFavorite($idUser, $idProduct)
    {
        
        $res = FavoritesService::add($idUser, $idProduct);

        
        $resArray = json_decode(json_encode($res), true);

       
        if (isset($resArray['error']) && $resArray['error']) {
            
          
            $code = isset($resArray['error_code']) ? $resArray['error_code'] : '';
            $msg = isset($resArray['msg']) ? $resArray['msg'] : '';

           
            if ($code == '23000' || strpos($msg, 'Duplicate') !== false) {
                return self::performRemove($idUser, $idProduct);
            }

            
            return $res;
        }

        
        return (object)['error' => false, 'msg' => 'Agregado a favoritos', 'action' => 'added'];
    }

   
    private static function performRemove($idUser, $idProduct) {
        $res = FavoritesService::remove($idUser, $idProduct);
        
        // Forzamos respuesta de éxito
        return (object)['error' => false, 'msg' => 'Eliminado de favoritos', 'action' => 'removed'];
    }
}
?>