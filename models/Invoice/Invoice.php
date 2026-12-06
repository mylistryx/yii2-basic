<?php

namespace app\models\Invoice;

use app\components\db\ActiveRecord;
use app\models\Cart\CartQuery;
use app\models\Identity\Identity;
use app\models\Promocode\Promocode;
use app\modules\shop\enums\PaymentTables;
use yii\helpers\ArrayHelper;

/**
 * @property string $id
 * @property string $created_at
 * @property string $updated_at
 */
class Invoice extends ActiveRecord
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
