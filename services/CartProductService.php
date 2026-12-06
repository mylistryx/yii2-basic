<?php

namespace app\services\services;

use app\models\Cart\Cart;
use app\models\CartProduct\CartProduct;
use app\models\Product\Product;

class CartProductService
{
    public function getCartProduct(Cart $cart, Product $product): CartProduct
    {
        if (!$cartProduct = CartProduct::findOne(['cart_id' => $cart->id, 'product_id' => $product->id])) {
            $cartProduct = new CartProduct([
                'cart_id'    => $cart->id,
                'product_id' => $product->id,
                'quantity'   => 0,
            ]);
        }

        return $cartProduct;
    }

    public function removeAll(Cart $cart, Product $product): void
    {
        CartProduct::deleteAll(['cart_id' => $cart->id, 'product_id' => $product->id]);
    }

    public function removeOne(Cart $cart, Product $product): void
    {
        $cartProduct = $this->getCartProduct($cart, $product);
        $cartProduct->quantity--;
        if ($cartProduct->quantity < 1) {
            $cartProduct->delete();
        } else {
            $cartProduct->save();
        }
    }

    public function add(Cart $cart, Product $product): void
    {
        $cartProduct = $this->getCartProduct($cart, $product);
        $cartProduct->quantity++;
        $cartProduct->save();
    }
}
