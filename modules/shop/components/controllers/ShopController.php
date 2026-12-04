<?php

namespace app\modules\shop\components\controllers;

use app\components\controllers\WebController;

abstract class ShopController extends WebController
{
    public $layout = '@shop/views/layouts/main';
    public $viewPath = '@shop/views/views';
}
