<?php

namespace app\components\controllers;

use yii\helpers\ArrayHelper;

class AdminController extends WebController
{
    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), []);
    }
}
