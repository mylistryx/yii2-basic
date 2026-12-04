<?php

use app\components\migrations\Migration;
use app\modules\shop\enums\PaymentTables;

class m261204_122708_create_table_cart_product extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(PaymentTables::CartProduct, [
            'cart_id'    => $this->uuid()->notNull(),
            'product_id' => $this->uuid()->null(),
            'quantity'   => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime()->notNull(),
        ]);

        $this->addPk(PaymentTables::CartProduct, ['cart_id', 'product_id']);

        $this->addFK(PaymentTables::CartProduct, PaymentTables::Cart, 'CASCADE', 'CASCADE');
        $this->addFK(PaymentTables::CartProduct, PaymentTables::Product, 'SET NULL', 'SET NULL');
    }

    public function safeDown(): void
    {
        $this->dropFk(PaymentTables::CartProduct, PaymentTables::Product);
        $this->dropFk(PaymentTables::CartProduct, PaymentTables::Cart);

        $this->dropTable(PaymentTables::CartProduct);
    }
}
