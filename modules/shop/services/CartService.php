<?php

namespace app\modules\shop\services;

use app\modules\shop\models\Cart\Cart;
use app\modules\shop\models\Order\Order;
use Throwable;
use Yii;
use yii\base\InvalidArgumentException;
use yii\web\IdentityInterface;

class CartService
{
    public static function getCartById(int|string $id): Cart
    {
        return Cart::findOne($id) ?? throw new InvalidArgumentException('Cart not found');
    }

    public static function getCartByIdentity(IdentityInterface $identity): Cart
    {
        return Cart::findOne(['identity_id' => $identity->id]) ?? throw new InvalidArgumentException('Cart not found');
    }

    public static function clearCart(Cart $cart): void
    {
        $cart->delete();
    }

    public function checkOut(Cart $cart): Order
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $order = new Order([
                'cart_id' => $cart->id,
                'identity_id' => $cart->identity_id,
                ''
            ]);
            $order->save();

            $cart->identity_id = null;
            $cart->save();
            $transaction->commit();
            return $order;
        } catch (Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }
}
