<?php

use app\components\migrations\Migration;
use app\enums\Tables;

class m261204_122932_create_table_delivery extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(Tables::Delivery, [
            'id'            => $this->uuidPK(),
            'name'          => $this->string()->notNull(),
            'price'         => $this->integer()->notNull(),
            'free_possible' => $this->boolean()->notNull()->defaultValue(false),
            'created_at'    => $this->datetime()->notNull(),
            'updated_at'    => $this->datetime()->notNull(),
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable(Tables::Delivery);
    }
}
