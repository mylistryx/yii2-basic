<?php

use app\components\migrations\Migration;
use app\modules\shop\enums\PaymentTables;

class m261204_123740_create_table_invoice extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(PaymentTables::Invoice, [
            'id'         => $this->uuidPK(),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime()->notNull(),
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable(PaymentTables::Invoice);
    }
}
