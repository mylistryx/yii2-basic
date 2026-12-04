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

return [
    '/'        => '/site/index',
    '/about'   => '/site/about',
    '/contact' => '/contact/index',
//    '/shop'    => '/shop/index',
    $authGroup,
    $signupGroup,
];
