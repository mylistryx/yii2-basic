<?php

use yii\web\GroupUrlRule;

$authGroup = new GroupUrlRule([
    'routePrefix' => '/auth',
    'rules'       => [
        'login'  => 'login',
        'logout' => 'logout',
    ],
]);

$signupGroup = new GroupUrlRule([
    'routePrefix' => '/signup',
    'rules'       => [
        'signup'       => 'index',
        'verify-email' => 'verify-email',
    ],
]);

$adminGroup = new GroupUrlRule([
    'prefix' => '/admin',
    'rules'  => [
        ''                      => 'site/index',
        '<controller>/<action>' => '<controller>/<action>',
    ],
]);

$apiGroup = new GroupUrlRule([
    'prefix'      => 'api',
//    'routePrefix' => 'api',
    'rules'       => [
        '' => 'site/index',
        '<controller>/<action>' => '<controller>/<action>',
    ],
]);

$shopGroup = new GroupUrlRule([
    'prefix'      => 'shop',
//    'routePrefix' => 'api',
    'rules'       => [
        '' => 'site/index',
        '<controller>/<action>' => '<controller>/<action>',
    ],
]);

return [
    '/'        => '/site/index',
    '/about'   => '/site/about',
    '/contact' => '/contact/index',
    $authGroup,
    $signupGroup,
    $adminGroup,
    $apiGroup,
    $shopGroup,
];
