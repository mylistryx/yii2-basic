<?php

namespace app\models\Order;

use app\components\db\ActiveRecord;
use app\models\Identity\Identity;
use app\modules\shop\enums\PaymentTables;
use app\modules\shop\models\Order\Invoice;
use yii\helpers\ArrayHelper;

/**
 * @property string $id
 * @property string $order_id
 * @property string $identity_id
 * @property null|string $invoice_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Order $Order
 * @property Identity $Identity
 * @property null|Invoice $Invoice
 */
class Order extends ActiveRecord
{
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';

    public static function tableName(): string
    {
        return PaymentTables::Order->value;
    }

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), []);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    public static function find(): OrderQuery
    {
        return new OrderQuery(static::class);
    }
}
