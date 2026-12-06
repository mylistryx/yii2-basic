<?php

use app\components\migrations\Migration;
use app\enums\Tables;

/**
 * @property string $id
 * @property string $name
 * @property null|string $description
 * @property float $price
 * @property string $created_at
 * @property string $updated_at
 */
class m261204_122531_create_table_product extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(Tables::Product->value, [
            'id'          => $this->uuidPK(),
            'name'        => $this->string()->notNull(),
            'description' => $this->text()->notNull(),
            'price'       => $this->integer()->notNull(),
            'created_at'  => $this->dateTime()->notNull(),
            'updated_at'  => $this->dateTime()->notNull(),
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable(Tables::Product->value);
    }
}
