<?php

namespace app\modules\admin\controllers;

use app\components\controllers\CrudController;
use app\models\Cart\Cart;
use app\models\Cart\CartSearch;

final class CartController extends CrudController
{
    public ?string $modelClass = Cart::class;
    public ?string $searchModelClass = CartSearch::class;
}
