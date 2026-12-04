<?php

namespace app\enums;

use app\components\enums\TablesListEnumInterface;
use app\components\traits\EnumToArrayTrait;

enum Tables: string implements TablesListEnumInterface
{
    use EnumToArrayTrait;

    case Identity = 'identity';
}
