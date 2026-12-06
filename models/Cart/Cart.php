<?php

namespace app\models\Cart;

use app\components\db\ActiveRecord;
use app\components\enums\TablesEnumInterface;
use app\models\Identity\Identity;
use app\models\Promocode\Promocode;
use app\enums\Tables;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;

/**
 * @property string $id
 * @property null|string $identity_id
 * @property null|string $promocode_id
 * @property int $amount
 * @property int $discount
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read Identity|null $identity
 * @see self::getIdentity()
 *
 * @property-read Promocode|null $promocode
 * @see self::getPromocode()
 */
class Cart extends ActiveRecord
{
    public static ?TablesEnumInterface $table = Tables::Cart;
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
            ['amount', 'integer', 'min' => 1],
            ['discount', 'integer', 'min' => 0],
            ['identity_id', 'exist', 'targetRelation' => 'identity', 'id', 'skipOnEmpty' => true],
            ['promocode_id', 'exist', 'targetRelation' => 'promocode', 'skipOnEmpty' => true],
        ]);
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

    public function getIdentity(): ActiveQuery
    {
        return $this->hasOne(Identity::class, ['identity_' => 'id']);
    }

    public function getPromocode(): ActiveQuery
    {
        return $this->hasOne(Promocode::class, ['promocode_id' => 'id']);
    }
}
