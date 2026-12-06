<?php

namespace app\controllers\shop;

use app\components\controllers\WebController;
use yii\web\Response;

final class OrderController extends WebController
{
    public function actionIndex(): Response
    {
        return $this->render('index');
    }

    public function actionAdd(int $productId, int $userId): Response
    {

    }

    public function actionRemove(int $productId, int $userId): Response
    {

    }
}
