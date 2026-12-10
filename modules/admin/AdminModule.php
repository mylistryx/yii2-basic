<?php

namespace app\modules\admin;

use yii\base\BootstrapInterface;
use yii\base\Module;

class AdminModule extends Module implements BootstrapInterface
{
    public function bootstrap($app): void
    {
        $urlManager = $app->getUrlManager();
    }
}
