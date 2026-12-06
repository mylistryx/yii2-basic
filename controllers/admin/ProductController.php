<?php
namespace app\controllers\admin;

use app\modules\shop\components\controllers\ShopAdminController;
use yii\web\Response;

final class ProductController extends ShopAdminController
{
    public function actionIndex(): Response
    {
        return $this->render('index');
    }
}
