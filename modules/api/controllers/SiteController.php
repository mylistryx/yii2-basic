<?php

namespace app\modules\api\controllers;

use app\components\controllers\ApiController;
use yii\web\Response;

final class SiteController extends ApiController
{
    public function actionIndex(): array
    {
        die('1');
        return [
            'success' => true,
            'code'    => 200,
            'data'    => [
                'response' => 'OK',
            ],
        ];
    }
}
