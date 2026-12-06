<?php

use app\components\migrations\Migration;
use app\enums\Tables;

class m261204_122331_create_table_product_category extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(Tables::ProductCategory, [
            'id'          => $this->uuidPK(),
            'parent_id'   => $this->uuid(),
            'name'        => $this->string()->notNull()->unique(),
            'description' => $this->string()->notNull(),
            'is_active'   => $this->boolean()->notNull()->defaultValue(true),
            'created_at'  => $this->dateTime()->notNull(),
            'updated_at'  => $this->dateTime()->notNull(),
        ]);

        $this->addFK(
            Tables::ProductCategory,
            Tables::ProductCategory,
            'CASCADE',
            'CASCADE',
            'parent_id',
        );
    }

    public function safeDown(): void
    {
        $this->dropFk(Tables::ProductCategory, Tables::ProductCategory);
        $this->dropTable(Tables::ProductCategory);
    }
}
