<?php

use app\components\migrations\Migration;
use app\enums\Tables;

class m261205_143106_create_table__discount extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(Tables::Discount, [
            'id'          => $this->uuidPK(),
            'category_id' => $this->uuid()->notNull(),
            'value'       => $this->integer()->notNull(),
            'starts_at'   => $this->dateTime()->notNull(),
            'expires_at'  => $this->dateTime()->notNull(),
            'is_active'   => $this->boolean()->notNull(),
            'created_at'  => $this->dateTime()->notNull(),
            'updated_at'  => $this->dateTime()->notNull(),
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable(Tables::Discount);
    }
}
