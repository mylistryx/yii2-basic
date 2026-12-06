<?php

namespace app\services\services;

use app\models\Cart\Cart;
use app\models\Order\Order;

class OrderService
{
    public function createNewOrder(Cart $cart): Order
    {
        return new Order($cart);
    }
}
