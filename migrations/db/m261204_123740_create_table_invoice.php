<?php

use app\components\migrations\Migration;
use app\enums\Tables;

class m261204_123740_create_table_invoice extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(Tables::Payment, [
            'id'         => $this->uuidPK(),
            'legal_id'   => $this->uuid()->notNull(),
            'order_id'   => $this->uuid()->notNull(),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime()->notNull(),
        ]);

        $this->addFK(Tables::Payment,Tables::Legal);
    }

    public function safeDown(): void
    {
        $this->dropTable(Tables::Payment);
    }
}
