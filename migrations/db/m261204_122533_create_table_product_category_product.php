<?php

use app\components\migrations\Migration;
use app\enums\Tables;

class m261204_122533_create_table_product_category_product extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(Tables::ProductCategoryProduct, [
            'product_category_id' => $this->uuid()->notNull(),
            'product_id'          => $this->uuid()->notNull(),
            'created_at'          => $this->dateTime()->notNull(),
            'updated_at'          => $this->dateTime()->notNull(),
        ]);

        $this->addFK(Tables::ProductCategoryProduct, Tables::ProductCategory, 'CASCADE', 'CASCADE');
        $this->addFK(Tables::ProductCategoryProduct, Tables::Product, 'CASCADE', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropFk(Tables::ProductCategoryProduct, Tables::Product);
        $this->dropFk(Tables::ProductCategoryProduct, Tables::ProductCategory);

        $this->dropTable(Tables::ProductCategoryProduct);
    }
}
