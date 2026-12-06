<?php

namespace app\models\CartProduct;

use app\components\db\ActiveRecord;
use app\models\Cart\Cart;
use app\models\Product\Product;
use app\modules\shop\enums\PaymentTables;
use yii\helpers\ArrayHelper;

/**
 * @property string $cart_id
 * @property string $product_id
 * @property int $quantity
 * @property string $created_at
 * @property string $updated_at
 *
 * @property \app\models\Cart\Cart $Cart
 * @property \app\models\Product\Product $Product
 */
class CartProduct extends ActiveRecord
{
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';

    public static function tableName(): string
    {
        return PaymentTables::CartProduct->value;
    }

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), []);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    public function relations(): array
    {
        return ArrayHelper::merge(parent::relations(), [
            'Cart'    => Cart::class,
            'Product' => Product::class,
        ]);
    }

    public static function find(): CartProductQuery
    {
        return new CartProductQuery(static::class);
    }
}
