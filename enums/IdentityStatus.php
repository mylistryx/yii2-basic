<?php

namespace app\enums;

use app\components\traits\EnumToArrayTrait;

enum IdentityStatus: int
{
    use EnumToArrayTrait;

    case Unconfirmed = 1;
    case Active = 100;
}
