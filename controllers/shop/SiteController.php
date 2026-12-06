<?php

namespace app\controllers\shop;

use app\components\controllers\WebController;
use app\models\Product\Product;
use yii\web\Response;

final class SiteController extends WebController
{
    public function actionIndex(): Response
    {
        $products = Product::find()->all();

        return $this->render('index', [
            'products' => $products,
        ]);
    }
}
