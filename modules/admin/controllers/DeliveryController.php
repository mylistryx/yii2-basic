<?php

namespace app\modules\admin\controllers;

use app\components\controllers\CrudController;
use app\models\Delivery\Delivery;
use app\models\Delivery\DeliverySearch;

final class DeliveryController extends CrudController
{
    public ?string $modelClass = Delivery::class;
    public ?string $searchModelClass = DeliverySearch::class;
}
