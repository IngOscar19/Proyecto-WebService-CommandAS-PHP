<?php

namespace App\models;

use App\services\OrderService;
use Config\utils\CustomException as excep;

class OrderModel
{
    public static function createOrder(float $total, $origin, $comments, string $client, string $users_idusers, $order_details, $status){
        
        $res = OrderService::createOrder($total, $origin, $comments, $client, $users_idusers, $order_details, $status);
        
        if($res['error']) throw new excep("008");
        
        return ['error'=>false, 'msg'=>[
            'idorder'=>$res['msg'], 
            'client'=>$client,
            'total'=>$total,
            'status'=>$status, 
            'comment'=>$comments
        ]];
    }
    
    public static function viewOrders(){
        return OrderService::viewOrders();
    }
    
    public static function viewOrder($idorder){
        return OrderService::viewOrder($idorder);
    }
    
    
    public static function updateStatus(int $status, string $idorder, string $users_idusers){
        $res = OrderService::updateStatus($status, $idorder, $users_idusers);
        if($res['error']) throw new excep("009");
        return $res;
    }
    
    public static function lastOrder($iduser){
        return OrderService::lastOrder($iduser);
    }

    public static function viewOrdersByUser($iduser){
        return OrderService::viewOrdersByUser($iduser);
    }
}
?>