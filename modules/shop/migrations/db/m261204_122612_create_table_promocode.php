<?php

use app\components\migrations\Migration;
use app\modules\shop\enums\PaymentTables;

class m261204_122612_create_table_promocode extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(PaymentTables::Promocode->value, [
            'id'            => $this->uuidPK(),
            'code'          => $this->string()->notNull(),
            'value_money'   => $this->money()->notNull()->defaultValue(0),
            'value_percent' => $this->integer()->notNull()->defaultValue(0),
            'created_at'    => $this->dateTime()->notNull(),
            'starts_at'     => $this->dateTime()->notNull(),
            'expires_at'    => $this->dateTime()->notNull(),
        ]);

        $this->batchInsert(PaymentTables::Promocode->value, ['id', 'code', 'value_money', 'value_percent', 'created_at', 'starts_at', 'expires_at'], [
            [1, 'PROMO10', 0, 10, '2026-12-01 13:00:00', '2026-12-01 00:00:00', '2027-01-31 23:59:00'],
            [2, 'PROMO20', 0, 20, '2026-12-01 13:00:00', '2026-12-01 00:00:00', '2027-01-31 23:59:00'],
            [3, 'NY1000', 1000, 0, '2026-12-01 13:00:00', '2026-12-01 00:00:00', '2027-01-01 23:59:00'],
            [4, 'NY1500', 1500, 0, '2026-12-01 13:00:00', '2026-12-01 00:00:00', '2027-01-01 23:59:00'],
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable(PaymentTables::Promocode->value);
    }
}
