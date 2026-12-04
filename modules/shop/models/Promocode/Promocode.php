<?php

namespace app\modules\shop\models\Promocode;

use app\components\db\ActiveRecord;
use app\modules\shop\enums\PaymentTables;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;

class Promocode extends ActiveRecord
{
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';
    public static function tableName(): string
    {
        return PaymentTables::Promocode->value;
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
        return ArrayHelper::merge(parent::relations(), []);
    }

    public static function find(): PromocodeQuery
    {
        return new PromocodeQuery(static::class);
    }
}
