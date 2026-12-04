<?php

namespace app\modules\shop\components\controllers;

use app\components\controllers\WebController;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;

abstract class ShopAdminController extends WebController
{
    public $layout = '@shop/views/layouts/main';
    public $viewPath = '@shop/views/views';

    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ]);
    }
}
