<?php

namespace app\services\services;

use app\models\Product\Product;
use yii\base\InvalidArgumentException;

class ProductService
{
    public static function getProductById(int|string $productId): Product
    {
        return Product::findOne($productId) ?? throw new InvalidArgumentException('Product not found');
    }
}
