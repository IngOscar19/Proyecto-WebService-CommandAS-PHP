<?php

namespace App\controllers;

use App\models\UserModel;

class UserController
{
    public function viewUsers(){
        echo json_encode(UserModel::viewUsers());
    }

    public function getProfile($data)
    {
        if (!isset($data->idusers)) {
            echo json_encode(['error' => true, 'msg' => 'ID de usuario requerido']);
            return;
        }
        echo json_encode(UserModel::getProfile($data->idusers));
    }

    public function updateProfile($data)
    {
        if (!isset($data->idusers)) {
            echo json_encode(['error' => true, 'msg' => 'Falta el ID de usuario']);
            return;
        }
        // Convertir objeto a array para el servicio
        $arrayData = json_decode(json_encode($data), true);
        echo json_encode(UserModel::updateProfile($arrayData));
    }
    
    public function adminUpdateUser($data){
        if(!isset($data->idusers) || !isset($data->rol)){
            echo json_encode(['error'=>true, 'msg'=>'Faltan datos (ID o Rol)']); 
            return;
        }

        // Convertir a array asociativo
        $arrayData = json_decode(json_encode($data), true);

        // Llamar al modelo
        $res = UserModel::adminUpdateUser($arrayData);
        
        // Convertir respuesta a array para manipulación
        $resArray = json_decode(json_encode($res), true);

        // Si es exitoso pero no trae mensaje, lo agregamos manualmente
        if (isset($resArray['error']) && !$resArray['error']) {
            if (empty($resArray['msg'])) {
                $resArray['msg'] = "Usuario actualizado correctamente";
            }
        }
        
        echo json_encode($resArray);
    }

    public function deleteUser($data){
        if(!isset($data->idusers)){
            echo json_encode(['error'=>true, 'msg'=>'Falta el ID del usuario a eliminar']); 
            return;
        }
        
        // 1. Ejecutamos la eliminación
        $res = UserModel::deleteUser($data->idusers);
        
        // 2. Convertimos a Array para poder manipularlo
        $resArray = json_decode(json_encode($res), true);

        // 3. CORRECCIÓN: Si es exitoso pero no hay mensaje, ponemos uno manual
        if (isset($resArray['error']) && !$resArray['error']) {
            if (empty($resArray['msg'])) {
                $resArray['msg'] = "Usuario eliminado correctamente";
            }
        }
        
        echo json_encode($resArray);
    }
}
?>