<?php

namespace App\services;
use Config\database\Methods as db;
use Config\utils\Utils;

class MenuService{
    public function viewIngredients() {
        try {
            // Consulta principal: obtener todos los productos activos
            $sql = "SELECT 
                        p.idproducts,
                        p.name,
                        p.price,
                        p.description,
                        p.category_idcategory,
                        c.name AS name_category
                    FROM products p
                    INNER JOIN category c ON p.category_idcategory = c.idcategory
                    WHERE p.active = 1
                    ORDER BY c.idcategory, p.name";
            
            $query = (object)[
                "query" => $sql,
                "params" => []
            ];
            
            // Usar tu método query() que retorna objeto con 'error' y 'msg'
            $result = db::query($query);
            
            if ($result->error) {
                return [
                    'error' => true,
                    'msg' => 'Error al consultar productos: ' . $result->msg
                ];
            }
            
            $products = $result->msg ?? [];
            
            if (empty($products)) {
                return [
                    'error' => false,
                    'msg' => []
                ];
            }
            
            // Obtener ingredientes para cada producto
            foreach ($products as &$product) {
                $productId = $product->idproducts;
                
                // Consulta de ingredientes desde products_ingredients
                $sqlIngredients = "SELECT 
                                    i.idingredients,
                                    i.name,
                                    i.cost,
                                    i.stock,
                                    pi.required,
                                    pi.extra
                                FROM products_ingredients pi
                                INNER JOIN ingredients i ON pi.ingredients_idingredients = i.idingredients
                                WHERE pi.products_idProducts = ?
                                  AND i.active = 1
                                ORDER BY pi.required DESC, i.name ASC";
                
                $queryIngredients = (object)[
                    "query" => $sqlIngredients,
                    "params" => [$productId]
                ];
                
                $resultIngredients = db::query($queryIngredients);
                
                if ($resultIngredients->error) {
                    error_log("Error al obtener ingredientes del producto {$productId}: " . $resultIngredients->msg);
                    $product->ingredients = [];
                    continue;
                }
                
                $ingredients = $resultIngredients->msg ?? [];
                
                // Convertir ingredientes a array con tipos correctos
                $product->ingredients = array_map(function($ing) {
                    return [
                        'idingredients' => $ing->idingredients,
                        'name' => $ing->name,
                        'cost' => (float)$ing->cost,
                        'stock' => (int)$ing->stock,
                        'required' => (int)$ing->required,
                        'extra' => (float)$ing->extra
                    ];
                }, $ingredients);
            }
            
            // IMPORTANTE: Retornar en el formato esperado por el frontend
            return [
                'error' => false,
                'msg' => $products
            ];
            
        } catch (\Exception $e) {
            error_log("Error en viewIngredients: " . $e->getMessage());
            return [
                'error' => true,
                'msg' => 'Error al obtener el menú: ' . $e->getMessage()
            ];
        }
    }
    /* public static function sql(){
        $query = (object)[
            "query"=> "INSERT INTO `products_ingredients`(`id`, `products_idProducts`, `ingredients_idingredients`) 
            VALUES 
            (?,'8b4b5018-5e5c-457a-ab87-7b3b6064b86a','aae9dd0c-0e48-493d-ab3c-956946a5927a'),
            (?,'8b4b5018-5e5c-457a-ab87-7b3b6064b86a','175b29fd-1a2a-4d03-b7fd-7d71b16278bd'),
            (?,'8b4b5018-5e5c-457a-ab87-7b3b6064b86a','ae372207-d080-471a-be7d-042e360ff707');",
            "params" => [
                Utils::uuid(),
                Utils::uuid(),
                Utils::uuid()
            ]
            ];
            return db::save($query);
    } */
}

?>