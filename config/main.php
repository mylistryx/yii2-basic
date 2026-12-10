<?php

use app\modules\admin\AdminModule;
use app\modules\api\ApiModule;
use app\modules\shop\ShopModule;
use yii\caching\FileCache;
use yii\log\FileTarget;
use yii\rbac\DbManager;

return [
    'language'   => 'ru',
    'aliases'    => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'bootstrap'  => [
        'log',
        'admin',
                'apiv1',
        //        'shop',
    ],
    'modules'    => [
        'admin' => [
            'class' => AdminModule::class,
        ],
        'apiv1'   => [
            'class' => ApiModule::class,
        ],
        'shop'  => [
            'class' => ShopModule::class,
        ],
    ],
    'components' => [
        'cache'       => [
            'class' => FileCache::class,
        ],
        'log'         => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets'    => [
                [
                    'class'  => FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'authManager' => [
            'class' => DbManager::class,
        ],
    ],
    'vendorPath' => dirname(__DIR__) . '/vendor',
];
