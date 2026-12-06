<?php

use app\components\migrations\Migration;
use app\enums\Tables;

class m261204_122934_create_table_order extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(Tables::Order, [
            'id'             => $this->uuidPK(),
            'cart_id'        => $this->uuid()->notNull(),
            'identity_id'    => $this->uuid()->null(),
            'delivery_id'    => $this->uuid()->null(),
            'current_status' => $this->integer()->notNull(),
            'created_at'     => $this->dateTime()->notNull(),
            'updated_at'     => $this->dateTime()->notNull(),
        ]);

        $this->addFK(Tables::Order, Tables::Cart);
        $this->addFK(Tables::Order, Tables::Identity);

    }

    public function safeDown(): void
    {
        $this->dropFk(Tables::Order, Tables::Cart);
        $this->dropFK(Tables::Order, Tables::Identity);

        $this->dropTable(Tables::Order);
    }
}
