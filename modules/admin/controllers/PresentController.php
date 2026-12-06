<?php

namespace app\modules\admin\controllers;

use app\components\controllers\CrudController;
use app\models\Present\Present;
use app\models\Present\PresentSearch;

final class PresentController extends CrudController
{
    public ?string $modelClass = Present::class;
    public ?string $searchModelClass = PresentSearch::class;
}
