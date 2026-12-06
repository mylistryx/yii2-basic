<?php
namespace app\controllers\admin;

use app\modules\shop\components\controllers\ShopAdminController;
use yii\web\Response;

final class OrderController extends ShopAdminController
{
    public function actionIndex(): Response
    {
        return $this->render('index');
    }
}
