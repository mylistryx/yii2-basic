<?php

namespace app\models\CartProduct;

use app\components\db\ActiveRecord;
use app\components\enums\TablesEnumInterface;
use app\enums\Tables;
use app\models\Cart\Cart;
use app\models\Product\Product;
use yii\helpers\ArrayHelper;

/**
 * @property string $cart_id
 * @property string $product_id
 * @property int $quantity
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Cart $cart
 * @property Product $product
 */
class CartProduct extends ActiveRecord
{
    public static ?TablesEnumInterface $table = Tables::CartProduct;
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), []);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    public static function find(): CartProductQuery
    {
        return new CartProductQuery(static::class);
    }
}
