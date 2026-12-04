<?php

namespace app\modules\shop;

use Yii;
use yii\base\BootstrapInterface;
use yii\base\Module;
use yii\console\Application as ConsoleApplication;
use yii\helpers\ArrayHelper;
use yii\web\Application as WebApplication;

class ShopModule extends Module implements BootstrapInterface
{
    public function bootstrap($app): void
    {
        Yii::setAlias('@shop', __DIR__);

        $urlManager = $app->urlManager;
        $rules = require __DIR__ . '/config/rules.php';
        $urlManager->addRules($rules);

        if ($app instanceof ConsoleApplication) {

            Yii::configure($this, ArrayHelper::merge(
                require __DIR__ . '/config/main.php',
                require __DIR__ . '/config/console.php',
            ));
        }

        if ($app instanceof WebApplication) {
            Yii::configure($this, ArrayHelper::merge(
                require __DIR__ . '/config/main.php',
                require __DIR__ . '/config/web.php',
            ));
        }
    }
}
