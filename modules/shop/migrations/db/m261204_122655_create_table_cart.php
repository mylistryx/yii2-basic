<?php

use app\components\migrations\Migration;
use app\enums\Tables;
use app\modules\shop\enums\PaymentTables;

class m261204_122655_create_table_cart extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(PaymentTables::Cart->value, [
            'id'           => $this->uuidPK(),
            'identity_id'  => $this->uuid()->null()->unique(),
            'promocode_id' => $this->uuid()->null(),
            'sum'          => $this->money()->notNull()->defaultValue(0),
            'discount'     => $this->money()->notNull()->defaultValue(0),
            'created_at'   => $this->dateTime()->notNull(),
            'updated_at'   => $this->dateTime()->notNull(),
        ]);

        $this->addFK(PaymentTables::Cart, Tables::Identity);
        $this->addFk(PaymentTables::Cart, PaymentTables::Promocode);
    }

    public function safeDown(): void
    {
        $this->dropFk(PaymentTables::Cart, PaymentTables::Promocode);
        $this->dropFk(PaymentTables::Cart, Tables::Identity);

        $this->dropTable(PaymentTables::Cart->value);
    }
}
