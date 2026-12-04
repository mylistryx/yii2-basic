<?php

use app\components\migrations\Migration;
use app\modules\shop\enums\PaymentTables;
use Ramsey\Uuid\Uuid;

class m261204_122531_create_table_product extends Migration
{
    public function safeUp(): void
    {
        $this->createTable(PaymentTables::Product->value, [
            'id'    => $this->uuidPK(),
            'name'  => $this->string()->notNull(),
            'price' => $this->money()->notNull(),
        ]);

        $this->batchInsert(PaymentTables::Product->value, ['id', 'name', 'price'], [
            [Uuid::uuid7()->toString(), 'Кофе растворимый Monarch Лесной орех, 95 г', 419.24],
            [Uuid::uuid7()->toString(), 'Аэрозольная краска ТЕРМОКРАСКА CERTA термостойкая до 1200 градусов, антикоррозионная, для печей, мангалов, радиаторов и дымоходов, матовая, в баллончике, черная, 520мл', 211.41],
            [Uuid::uuid7()->toString(), 'Фонарь-прожектор', 147.00],
            [Uuid::uuid7()->toString(), 'Компрессор автомобильный беспроводной, мощный автоматический насос со встроенным аккумулятором,воздушный насос портативный электронный', 1410.35],
            [Uuid::uuid7()->toString(), 'Лента липучка для проводов, 5 м, 12 мм ширина / держатель для проводов / кабель менеджмент для пк, хомут, крепление, стяжки для пк', 99.49],
            [Uuid::uuid7()->toString(), 'Выключатель двухклавишный накладной с подсветкой, черный матовый, Stekker MSW10-21-05 София 49477', 213.50],
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable(PaymentTables::Product->value);
    }
}
