<?php

namespace app\modules\admin\controllers;

use app\components\controllers\CrudController;
use app\models\Invoice\Invoice;
use app\models\Invoice\InvoiceSearch;

final class InvoiceController extends CrudController
{
    public ?string $modelClass = Invoice::class;
    public ?string $searchModelClass = InvoiceSearch::class;
}
