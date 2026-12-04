<?php

namespace app\modules\shop\services;

use app\modules\shop\models\Product\Product;
use yii\base\InvalidArgumentException;

class ProductService
{
    public static function getProductById(int|string $productId): Product
    {
        return Product::findOne($productId) ?? throw new InvalidArgumentException('Product not found');
    }
}
