<?php

use yii\web\GroupUrlRule;

$authGroup = new GroupUrlRule([
    'routePrefix' => '/auth',
    'rules'       => [
        'login'  => 'login',
        'logout' => 'logout',
    ],
]);

return [
    ''         => '/site/index',
    '/about'   => '/site/about',
    '/contact' => '/contact/index',
    $authGroup,
];
