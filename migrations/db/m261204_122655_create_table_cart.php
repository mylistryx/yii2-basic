<?php

use app\components\migrations\Migration;
use app\enums\Tables;

class m261204_122655_create_table_cart extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(Tables::Cart->value, [
            'id'           => $this->uuidPK(),
            'identity_id'  => $this->uuid()->null()->unique(),
            'promocode_id' => $this->uuid()->null(),
            'sum'          => $this->integer()->notNull()->defaultValue(0),
            'discount'     => $this->integer()->notNull()->defaultValue(0),
            'created_at'   => $this->dateTime()->notNull(),
            'updated_at'   => $this->dateTime()->notNull(),
        ]);

        $this->addFK(Tables::Cart, Tables::Identity);
        $this->addFk(Tables::Cart, Tables::Promocode);
    }

    public function safeDown(): void
    {
        $this->dropFk(Tables::Cart, Tables::Promocode);
        $this->dropFk(Tables::Cart, Tables::Identity);

        $this->dropTable(Tables::Cart->value);
    }
}
