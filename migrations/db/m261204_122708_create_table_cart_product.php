<?php

use app\components\migrations\Migration;
use app\enums\Tables;

class m261204_122708_create_table_cart_product extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(Tables::CartProduct, [
            'cart_id'    => $this->uuid()->notNull(),
            'product_id' => $this->uuid()->null(),
            'quantity'   => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime()->notNull(),
        ]);

        $this->addPk(Tables::CartProduct, ['cart_id', 'product_id']);

        $this->addFK(Tables::CartProduct, Tables::Cart, 'CASCADE', 'CASCADE');
        $this->addFK(Tables::CartProduct, Tables::Product, 'SET NULL', 'SET NULL');
    }

    public function safeDown(): void
    {
        $this->dropFk(Tables::CartProduct, Tables::Product);
        $this->dropFk(Tables::CartProduct, Tables::Cart);

        $this->dropTable(Tables::CartProduct);
    }
}
