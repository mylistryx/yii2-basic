<?php

namespace app\models\Invoice;

use app\components\db\ActiveRecord;
use app\components\enums\TablesEnumInterface;
use app\enums\Tables;
use app\models\Cart\CartQuery;
use yii\helpers\ArrayHelper;

/**
 * @property string $id
 * @property string $created_at
 * @property string $updated_at
 */
class Invoice extends ActiveRecord
{
    public static ?TablesEnumInterface $table = Tables::Invoice;
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';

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

    public static function find(): CartQuery
    {
        return new CartQuery(static::class);
    }
}
