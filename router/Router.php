<?php

namespace Router;

use Config\utils\CustomException as exc;
use Config\Jwt\Jwt;
use App\controllers\AuthController;
use App\controllers\GraphicsController;
use App\controllers\MenuController;
use App\controllers\OrderController;
use App\controllers\UserController;
use App\controllers\FavoritesController;

class Router
{
    private static $routes = [
        "GET" => [
            "menu/viewIngredients" =>[MenuController::class, "viewIngredients", 1],
            "order/viewOrders" => [OrderController::class, "viewOrders", 1],
            "order/viewOrdersByUser" => [OrderController::class, "viewOrdersByUser", 1],
            "order/viewOrder" => [OrderController::class, "viewOrder", 1],
            "order/lastOrder" => [OrderController::class, "lastOrder", 1],
            "user/getProfile" => [UserController::class, "getProfile", 1],
            "user/viewUsers" => [UserController::class, "viewUsers", 1],
            "graphics/totalSales" => [GraphicsController::class, "totalSales", 1],
            "graphics/bestSeller" => [GraphicsController::class, "bestSeller", 1],
            "graphics/bestClient" => [GraphicsController::class, "bestClient", 1],
            "graphics/sales" => [GraphicsController::class, "sales", 1],
            "graphics/avgTime" => [GraphicsController::class, "avgTime", 1],
            "graphics/clientMonthlyFavorites" => [GraphicsController::class, "clientMonthlyFavorites", 1],
            "favorites/get" => [FavoritesController::class, "getFavorites", 1],
        ],
        "POST" => [
            "auth/signin" => [AuthController::class, "sign_in", 0],
            "auth/signup" => [AuthController::class, "sign_up", 0],  
            "auth/createUser" => [AuthController::class, "create_user", 1], 
            "order/createOrder" => [OrderController::class, "createOrder", 1],
            "favorites/toggle" => [FavoritesController::class, "toggle", 1],
        ],
        "PUT" => [
            "order/updateStatus" => [OrderController::class, 'updateStatus', 1],
            "user/adminUpdateUser" => [UserController::class, "adminUpdateUser", 1],
            "user/updateProfile" => [UserController::class, "updateProfile", 1],
        ],
        "DELETE" => [
            "user/deleteUser" => [UserController::class, "deleteUser", 1],
        ]
    ];

    public static function handle(String $method, String $uri, array $HEADERS)
    {
        $HEADERS = array_change_key_case($HEADERS, CASE_LOWER); 

        try {
            if (!isset(self::$routes[$method][$uri])) {
                throw new \Exception("Ruta no encontrada: " . $uri, 404);
            }

            $type_auth = self::$routes[$method][$uri][2];

            if (is_null($type_auth)) throw new exc("001"); 

            if ($type_auth === 0) {
                
               $expectedPass = 'bb1557a2774351913c8557251ec2cbb4'; 
                
                if (!isset($HEADERS['simple']) || $HEADERS['simple'] !== $expectedPass) {
                    throw new exc('006');
                }
            } else {
                if (!isset($HEADERS['authorization']) || !Jwt::Check(@$HEADERS['authorization'])) {
                    throw new exc('006');
                }
            }

            $callback = self::$routes[$method][$uri];
            $controllerClass = $callback[0];
            $methodName = $callback[1];

            if (!class_exists($controllerClass)) throw new exc("002");

            $controllerInstance = new $controllerClass();

            if (!method_exists($controllerInstance, $methodName)) throw new exc("003");

            $requestData = self::getRequestData($method);

            $response = call_user_func([$controllerInstance, $methodName], $requestData);
            
            if ($response) {
                echo json_encode($response);
            }

        } catch (exc $e) {
            echo json_encode($e->GetOptions());
        } catch (\Throwable $th) {
            echo json_encode(["error" => true, "msg" => $th->getMessage(), "error_code" => $th->getCode()]);
        }
    }

    // MÉTODO  PARA SOPORTAR DELETE CORRECTAMENTE
    private static function getRequestData(String $REQUEST_METHOD)
    {
        // 1. GET: Datos en Query String
        if ($REQUEST_METHOD === 'GET') {
            if (isset($_GET['params'])) {
                $decoded = json_decode($_GET['params'], false);
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $decoded;
                }
            }
            return (object) $_GET;
        }

        // 2. DELETE: Puede venir en Body O en Query String (Angular usa Query String por defecto)
        if ($REQUEST_METHOD === 'DELETE') {
            $input = file_get_contents("php://input");
            // Si hay cuerpo, úsalo
            if (!empty($input)) {
                $decoded = json_decode($input, false);
                if (json_last_error() === JSON_ERROR_NONE) return $decoded;
            }
            // Si no hay cuerpo, usa $_GET (Aquí es donde Angular envía el idusers)
            return (object) $_GET;
        }
        
        // 3. POST / PUT / PATCH: Datos en Body
        if (in_array($REQUEST_METHOD, ['POST', 'PUT', 'PATCH'])) {
            $requestData = file_get_contents("php://input");
            if (empty($requestData)) {
                return new \stdClass();
            }
            $decoded = json_decode($requestData, false);
            if (json_last_error() !== JSON_ERROR_NONE) {
                error_log("Error JSON: " . json_last_error_msg());
                return new \stdClass();
            }
            return $decoded;
        }
        
        return new \stdClass();
    }
}
?>