<?php

namespace App\services;

use Config\database\Methods as db;

class UserService {

    
    public static function viewUsers(){
        $query = (object)[
          
            "query" => "SELECT idusers, name, email, phone, rol FROM users ORDER BY name ASC",
            "params" => []
        ];
        return db::query($query);
    }

    
    public static function getProfile($iduser) {
        $query = (object)[
            "query" => "SELECT idusers, name, email, phone, rol FROM users WHERE idusers = ?",
            "params" => [$iduser]
        ];
        return db::query_one($query);
    }

   
    public static function updateProfile($data) {
        $sql = "UPDATE users SET name = ?, email = ?, phone = ?";
        $params = [
            $data['name'],
            $data['email'],
            $data['phone']
        ];

        if (isset($data['password']) && !empty($data['password'])) {
            $sql .= ", password = ?";
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $sql .= " WHERE idusers = ?";
        $params[] = $data['idusers'];

        $query = (object)[
            "query" => $sql,
            "params" => $params
        ];

        return db::query($query); 
    }

    public static function adminUpdateUser($data) {
        $sql = "UPDATE users SET name = ?, phone = ?, rol = ?"; 
        $params = [
            $data['name'],
            $data['phone'],
            $data['rol']
        ];

        
        if (isset($data['password']) && !empty($data['password'])) {
            $sql .= ", password = ?";
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $sql .= " WHERE idusers = ?";
        $params[] = $data['idusers'];

        $query = (object)[
            "query" => $sql,
            "params" => $params
        ];

        return db::query($query); 
    }

    public static function deleteUser($iduser) {
       
        
        $query = (object)[
            "query" => "DELETE FROM users WHERE idusers = ?",
            "params" => [$iduser]
        ];

        return db::query($query);
    }
}
?>