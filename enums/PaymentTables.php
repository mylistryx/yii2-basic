<?php

namespace app\modules\payment\enums;

use app\components\enums\TablesEnumInterface;
use app\components\traits\EnumToArrayTrait;

/**
 * Таблицы используемые для платежной системы.
 */
enum PaymentTables: string implements TablesEnumInterface
{
    use EnumToArrayTrait;


}
