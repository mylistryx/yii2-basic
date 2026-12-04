<?php

use yii\web\GroupUrlRule;

return [
//    'shop' => 'shop/catalog/index',
new GroupUrlRule([
    'prefix'      => '/shops',
    'routePrefix' => '/shop',
    'rules'       => [
        'shop' => 'site/index',
        'cart'    => 'cart/index',
    ],
]),
];
