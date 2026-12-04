<?php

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
    'bootstrap'  => ['log', 'shops'],
    'modules'    => [
        'shops' => [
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
