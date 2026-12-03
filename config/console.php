<?php

use app\components\migrations\MigrateController;
use yii\faker\FixtureController;

return [
    'id'                  => 'app-console',
    'basePath'            => dirname(__DIR__),
    'controllerNamespace' => 'app\console\controllers',
    'controllerMap'       => [
        'fixture' => [
            'class' => FixtureController::class,
        ],
        'migrate' => [
            'class'        => MigrateController::class,
        ],
    ],
];
