<?php

    namespace App\controllers;
    
    use App\models\AuthModel;
    
    class AuthController
    {
        public function sign_in($data){
            echo json_encode(AuthModel::sign_in($data->name, $data->password));
        }
        
        // Registro PÚBLICO (Solo para Clientes)
        public function sign_up($data){
            echo json_encode(AuthModel::sign_up(
                $data->name, 
                $data->password, 
                $data->phone
            ));
        }
        
        // Creación INTERNA (Para Empleados: Admin, Cajero, Cocinero)
        public function create_user($data){
            
            if (!isset($data->rol)) {
                echo json_encode(["error" => true, "msg" => "El rol es requerido"]);
                return;
            }
            
            
            $valid_roles = ["0", "1", "2"]; 
            
            // Convertimos a string para comparar seguramente
            $rol = (string)$data->rol;

            if (!in_array($rol, $valid_roles)) {
                echo json_encode([
                    "error" => true, 
                    "msg" => "Rol inválido para creación interna. Recibido: " . $rol
                ]);
                return;
            }
            
            echo json_encode(AuthModel::create_user(
                $data->name, 
                $data->password, 
                $data->phone, 
                $rol
            ));
        }
    }
?>