<?php

use app\components\migrations\MigrateController;
use app\components\rbac\RbacController;

return [
    'controllerNamespace' => 'app\modules\shop\console\controllers',
    'controllerMap'       => [
        'migrate' => [
            'class'          => MigrateController::class,
            'migrationPath'  => '@shop/migrations/db',
            'migrationTable' => '{{%shop_migrations}}',
        ],
        'rbac'    => [
            'class'          => RbacController::class,
            'migrationPath'  => '@shop/migrations/rbac',
            'migrationTable' => '{{%shop_migrations_rbac}}',
        ],
    ],
    'components'          => [],
];
