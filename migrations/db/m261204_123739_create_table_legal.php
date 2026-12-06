<?php

use app\components\migrations\Migration;
use app\enums\Tables;

class m261204_123739_create_table_legal extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(Tables::Legal, [
            'id'         => $this->uuidPK(),
            'name'       => $this->string()->notNull(),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime()->notNull(),
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable(Tables::Legal);
    }
}
