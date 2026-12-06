<?php

namespace app\modules\admin\controllers;

use app\components\controllers\CrudController;
use app\models\Discount\ProductCategoryDiscount;
use app\models\Discount\ProductCategoryDiscountSearch;

final class ProductCategoryDiscountController extends CrudController
{
    public ?string $modelClass = ProductCategoryDiscount::class;
    public ?string $searchModelClass = ProductCategoryDiscountSearch::class;
}
