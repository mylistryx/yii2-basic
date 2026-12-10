<?php

namespace app\components\controllers;

use yii\helpers\ArrayHelper;

class ShopController extends WebController
{
    public $layout = '@shop/layouts/main';
    public $viewPath = '@shop/views';

    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), []);
    }
}
