<?php

use app\components\migrations\Migration;
use app\enums\Tables;

class m261204_122933_create_table_present extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(Tables::Present, [
            'id'          => $this->uuidPK(),
            'product_id'  => $this->uuid()->notNull(),
            'delivery_id' => $this->uuid()->notNull(),
            'minimal'     => $this->integer()->notNull(),
            'created_at'  => $this->datetime()->notNull(),
            'updated_at'  => $this->datetime()->notNull(),
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable(Tables::Present);
    }
}
