<?php
namespace app\modules\admin\controllers;

use app\components\controllers\AdminController;
use yii\web\Response;

final class SiteController extends AdminController
{
    public function actionIndex(): Response
    {
        $this->response->data = [
            'TEST' => 'TEST'
        ];

        return $this->response;
    }
}
