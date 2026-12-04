<?php

namespace app\modules\payment\enums;

use app\components\enums\TablesListEnumInterface;
use app\components\traits\EnumToArrayTrait;

/**
 * Таблицы используемые для платежной системы.
 */
enum PaymentTables: string implements TablesListEnumInterface
{
    use EnumToArrayTrait;

    /**
     * Инвойсы оплаты. Пока прототип.
     */
    case Invoice = 'invoice';
}
