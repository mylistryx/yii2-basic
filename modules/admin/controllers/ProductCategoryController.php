<?php

namespace app\modules\admin\controllers;

use app\components\controllers\CrudController;
use app\models\ProductCategory;
use app\models\ProductCategory\ProductCategorySearch;

final class ProductCategoryController extends CrudController
{
    public ?string $modelClass = ProductCategory::class;
    public ?string $searchModelClass = ProductCategorySearch::class;
}
