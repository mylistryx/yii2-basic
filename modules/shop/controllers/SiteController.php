<?php

namespace app\modules\shop\controllers;

use app\modules\shop\components\controllers\ShopController;
use app\modules\shop\models\Product\Product;
use yii\web\Response;

final class SiteController extends ShopController
{
    public function actionIndex(): Response
    {
        $products = Product::find()->all();

        return $this->render('index', [
            'products' => $products,
        ]);
    }
}
