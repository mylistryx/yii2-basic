<?php

namespace app\enums;

use app\components\traits\EnumToArrayTrait;

enum OrderStatus: int
{
    use EnumToArrayTrait;

    case New = 1;
    case Canceled = 100;
    case Payed = 200;
}
