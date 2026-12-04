<?php

namespace app\modules\shop\models\CartProduct;

use app\components\db\ActiveRecord;
use app\modules\shop\enums\PaymentTables;
use app\modules\shop\models\Cart\Cart;
use app\modules\shop\models\Product\Product;
use yii\helpers\ArrayHelper;

/**
 * @property string $cart_id
 * @property string $product_id
 * @property int $quantity
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Cart $Cart
 * @property Product $Product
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
