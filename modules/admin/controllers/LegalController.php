<?php

namespace app\modules\admin\controllers;

use app\components\controllers\CrudController;
use app\models\Order\Legal;
use app\models\Order\LegalSearch;

final class LegalController extends CrudController
{
    public ?string $modelClass = Legal::class;
    public ?string $searchModelClass = LegalSearch::class;
}
