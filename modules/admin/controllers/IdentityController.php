<?php

namespace app\modules\admin\controllers;

use app\components\controllers\CrudController;
use app\models\Identity\Identity;
use app\models\Identity\IdentitySearch;

final class IdentityController extends CrudController
{
    public ?string $modelClass = Identity::class;
    public ?string $searchModelClass = IdentitySearch::class;
}
