<?php
namespace app\modules\admin\controllers;

use app\components\controllers\AdminController;
use yii\web\Response;

final class PromocodeController extends AdminController
{
    public function actionIndex(): Response
    {
        return $this->render('index');
    }
}
