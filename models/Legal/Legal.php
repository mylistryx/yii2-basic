<?php

namespace app\models\Order;

use app\components\db\ActiveRecord;
use app\components\enums\TablesEnumInterface;
use app\enums\OrderStatus;
use app\enums\Tables;
use app\models\Cart\Cart;
use app\models\Identity\Identity;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;

/**
 * @property string $id
 * @property string $legal_id
 * @property string $name
 * @property string $created_at
 * @property string $updated_at
 */
class Legal extends ActiveRecord
{
    public static ?TablesEnumInterface $table = Tables::Order;
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';

    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), []);
    }

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
        ]);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    public static function find(): LegalQuery
    {
        return new LegalQuery(static::class);
    }
}
