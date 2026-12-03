<?php

use app\components\migrations\MigrateController;
use app\components\rbac\RbacController;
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
            'class' => MigrateController::class,
        ],
        'rbac'    => [
            'class' => RbacController::class,
        ],
    ],
];
