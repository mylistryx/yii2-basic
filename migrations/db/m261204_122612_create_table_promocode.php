<?php

use app\components\migrations\Migration;
use app\enums\Tables;

class m261204_122612_create_table_promocode extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(Tables::Promocode->value, [
            'id'         => $this->uuidPK(),
            'code'       => $this->string()->notNull(),
            'value'      => $this->integer()->notNull(),
            'minimal'    => $this->integer()->notNull(),
            'starts_at'  => $this->date()->notNull(),
            'expires_at' => $this->date()->notNull(),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime()->notNull(),
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable(Tables::Promocode->value);
    }
}
