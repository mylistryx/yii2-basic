<?php

namespace app\modules\payment;

use Yii;
use yii\base\BootstrapInterface;
use yii\base\Module;
use yii\console\Application as ConsoleApplication;
use yii\helpers\ArrayHelper;
use yii\web\Application as WebApplication;

class PaymentModule extends Module implements BootstrapInterface
{
    public function bootstrap($app): void
    {
        Yii::setAlias('@payment', __DIR__);

        $urlManager = $app->urlManager;
        $urlManager->addRules(require __DIR__ . '/config/rules.php');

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
