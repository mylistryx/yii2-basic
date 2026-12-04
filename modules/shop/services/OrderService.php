<?php

namespace app\modules\shop\services;

use app\modules\shop\models\Cart\Cart;
use app\modules\shop\models\Order\Order;

class OrderService
{
    public function createNewOrder(Cart $cart): Order
    {
        return new Order($cart);
    }
}
