<?php

use app\components\migrations\MigrateController;
use app\components\rbac\RbacController;

return [
    'controllerNamespace' => 'app\modules\payment\console\controllers',
    'controllerMap'       => [
        'migrate' => [
            'class'          => MigrateController::class,
            'migrationPath'  => '@payment/migrations/db',
            'migrationTable' => '{{%migrations_payment}}',
        ],
        'rbac'    => [
            'class'          => RbacController::class,
            'migrationPath'  => '@payment/migrations/rbac',
            'migrationTable' => '{{%migrations_payment_rbac}}',
        ],
    ],
    'components'          => [],
];
