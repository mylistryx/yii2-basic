<?php

declare(strict_types=1);

namespace app\fixtures;

use app\models\Identity\Identity;
use yii\test\ActiveFixture;

class IdentityFixture extends ActiveFixture
{
    public $modelClass = Identity::class;
}
