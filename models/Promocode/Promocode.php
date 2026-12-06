<?php

namespace app\models\Promocode;

use app\components\db\ActiveRecord;
use app\components\enums\TablesEnumInterface;
use app\enums\Tables;
use yii\helpers\ArrayHelper;

/**
 * @property string $id
 * @property string $code
 * @property integer $value
 * @property integer $minimal
 * @property string $starts_at
 * @property string $expires_at
 * @property string $created_at
 * @property string $updated_at
 */
class Promocode extends ActiveRecord
{
    public static TablesEnumInterface $table = Tables::Promocode;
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

    public function relations(): array
    {
        return ArrayHelper::merge(parent::relations(), []);
    }

    public static function find(): PromocodeQuery
    {
        return new PromocodeQuery(static::class);
    }
}
