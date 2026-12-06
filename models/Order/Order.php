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
 * @property string $cart_id
 * @property null|string $identity_id
 * @property int $current_status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property OrderStatus $status
 * @see self::getStatus()
 * @see self::setStatus()
 *
 * @property-read Cart $cart
 * @see self::getCart()
 *
 * @property-read Identity $identity
 * @see self::getIdentity()
 */
class Order extends ActiveRecord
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
            ['cart_id', 'required'],
            ['cart_id', 'exist', 'targetRelation' => 'cart'],
            ['identity_id', 'exist', 'targetRelation' => 'identity', 'skipOnEmpty' => true],
            ['current_status', 'required'],
            ['current_status', 'in', 'values' => OrderStatus::values()],
        ]);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    public static function find(): OrderQuery
    {
        return new OrderQuery(static::class);
    }

    public function getCart(): ActiveQuery
    {
        return $this->hasOne(Cart::class, ['cart_id' => 'id']);
    }

    public function getIdentity(): ActiveQuery
    {
        return $this->hasOne(Identity::class, ['identity_id' => 'id']);
    }

    public function getStatus(): OrderStatus
    {
        return OrderStatus::from($this->current_status ?? OrderStatus::New);
    }

    public function setStatus(OrderStatus $status): void
    {
        $this->current_status = $status->value;
    }
}
