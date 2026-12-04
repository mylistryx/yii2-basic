<?php

use app\components\migrations\Migration;
use app\enums\Tables;
use app\modules\shop\enums\PaymentTables;

class m261204_122934_create_table_order extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(PaymentTables::Order, [
            'id'          => $this->uuidPK(),
            'cart_id'     => $this->uuid()->notNull(),
            'identity_id' => $this->uuid()->notNull(),
            'invoice_id'  => $this->uuid()->null(),
            'created_at'  => $this->dateTime()->notNull(),
            'updated_at'  => $this->dateTime()->notNull(),
        ]);

        $this->addFK(PaymentTables::Order, PaymentTables::Cart);
        $this->addFK(PaymentTables::Order, Tables::Identity);
        $this->addFK(PaymentTables::Order, PaymentTables::Invoice);

    }

    public function safeDown(): void
    {
        $this->dropTable(PaymentTables::Order);
    }
}
