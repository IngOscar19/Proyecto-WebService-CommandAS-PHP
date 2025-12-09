<?php

namespace App\models;

use App\services\UserService;
// use Config\utils\CustomException as excep; // Descomentar si usas excepciones personalizadas

class UserModel
{
    // Conecta con el servicio
    public static function viewUsers(){
        return UserService::viewUsers();
    }

    public static function getProfile($iduser){
        return UserService::getProfile($iduser);
    }

    public static function updateProfile($data){
        return UserService::updateProfile($data);
    }

    public static function adminUpdateUser($data){
        return UserService::adminUpdateUser($data);
    }

    public static function deleteUser($iduser){
        return UserService::deleteUser($iduser);
    }
}
?>