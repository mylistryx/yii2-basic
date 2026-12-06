<?php

namespace app\controllers\api;

use app\components\controllers\ApiController;
use yii\web\Response;

final class SiteController extends ApiController
{
    public function index(): mixed
    {
        return [
            'status'   => 200,
            'response' => ['OK'],
        ];
    }
}
