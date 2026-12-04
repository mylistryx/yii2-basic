<?php
namespace app\modules\shop\controllers\admin;

use app\modules\shop\components\controllers\ShopAdminController;
use yii\web\Response;

final class PromocodeController extends ShopAdminController
{
    public function actionIndex(): Response
    {
        return $this->render('index');
    }
}
