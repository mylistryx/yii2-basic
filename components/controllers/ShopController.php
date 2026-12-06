<?php

namespace app\components\controllers;

use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;

class ShopController extends WebController
{
    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), []);
    }
}
