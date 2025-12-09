<?php

namespace App\services;
use Config\database\Methods as db;
use Config\Jwt\Jwt;
use Config\utils\Utils;
use Config\utils\CustomException as excep;

class AuthService
{
    public static function sign_in(string $name, string $password){
        // Busca usuario por nombre
        $query = (object)[
            "query" => "SELECT * FROM users WHERE name = ?",
            "params" => [$name]
        ];
        
        $res = db::query_one($query);
        
        // Asegurar que res sea objeto
        if (is_array($res)) { $res = (object) $res; }

        if ($res->error) throw new excep("004");
        
        // Si no hay datos, credenciales inválidas
        if (empty($res->msg)) throw new excep("005"); 

        // Asegurar que msg sea objeto
        $msj = is_array($res->msg) ? (object)$res->msg : $res->msg;

        // Verificar password
        if(!Utils::verify($password, $msj->password)) throw new excep("005");

        return (object)["error"=>false, "msg"=>$msj];
    }
    
   
    public static function sign_up(String $name, String $password, String $id, String $phone, String $rol = "3")
    {
        // 1. Validar nombre de usuario duplicado
        $checkQuery = (object)[
            "query" => "SELECT idusers FROM users WHERE name = ?",
            "params" => [$name]
        ];
        
        $existingUser = db::query_one($checkQuery);
        
        if (!$existingUser->error && !empty($existingUser->msg)) {
            return (object)[
                "error" => true,
                "msg" => "El nombre de usuario ya está en uso",
                "error_code" => "008"
            ];
        }
        
        // 2. Validar teléfono duplicado
        $checkPhoneQuery = (object)[
            "query" => "SELECT idusers FROM users WHERE phone = ?",
            "params" => [$phone]
        ];
        
        $existingPhone = db::query_one($checkPhoneQuery);
        
        if (!$existingPhone->error && !empty($existingPhone->msg)) {
            return (object)[
                "error" => true,
                "msg" => "El teléfono ya está registrado",
                "error_code" => "009"
            ];
        }
        
        // 3. Insertar usuario
        $query = (object)[
            "query" => "INSERT INTO `users`(`idusers`, `name`, `password`, `phone`, `rol`) VALUES (?,?,?,?,?)",
            "params" => [$id, $name, $password, $phone, $rol]
        ];
        
        $result = db::save($query);
        
        // Convertir Array a Objeto si es necesario
        if (is_array($result)) {
            $result = (object) $result;
        }
        
        if (!$result->error) {
            
            $rolNames = [
                "0" => "Administrador",
                "1" => "Cajero",
                "2" => "Cocinero",
                "3" => "Cliente"
            ];
            
            // Usamos stringval para asegurar que coincida la key
            $rolKey = (string)$rol;
            $rolName = $rolNames[$rolKey] ?? "Rol $rol";
            
            $result->msg = "Usuario creado exitosamente como $rolName";
        }
        
        return $result;
    }
}