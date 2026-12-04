<?php

namespace app\modules\shop\models\Cart;

use app\components\db\ActiveRecord;
use app\models\Identity\Identity;
use app\modules\shop\enums\PaymentTables;
use app\modules\shop\models\Promocode\Promocode;
use modules\shop\models\cart\CartQuery;
use yii\helpers\ArrayHelper;

/**
 * @property string $id
 * @property null|string $identity_id
 * @property null|string $promocode_id
 * @property float $sum
 * @property float $discount
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Identity|null $Identity
 * @property Promocode|null $Promocode
 */
class Cart extends ActiveRecord
{
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';

    public static function tableName(): string
    {
        return PaymentTables::Cart->value;
    }

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), []);
    }

    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), []);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    public function relations(): array
    {
        return ArrayHelper::merge(parent::relations(), [
            'Identity'  => Identity::class,
            'Promocode' => Promocode::class,
        ]);
    }

    public static function find(): CartQuery
    {
        return new CartQuery(static::class);
    }
}
