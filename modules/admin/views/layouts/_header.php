<?php

declare(strict_types=1);

use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\web\View;

/**
 * @var View $this
 */


$leftItems = [
    [
        'label' => 'Home',
        'url'   => ['/admin/site/index'],
    ],
    [
        'label' => 'Cart',
        'url'   => ['/admin/cart/index'],
    ],
    [
        'label' => 'Delivery',
        'url'   => ['/admin/delivery/index'],
    ],
    [
        'label' => 'Identity',
        'url'   => ['/admin/identity/index'],
    ],
    [
        'label' => 'Invoice',
        'url'   => ['/admin/invoice/index'],
    ],
    [
        'label' => 'Legal',
        'url'   => ['/admin/legal/index'],
    ],
    [
        'label' => 'Order',
        'url'   => ['/admin/order/index'],
    ],
    [
        'label' => 'Present',
        'url'   => ['/admin/present/index'],
    ],
    [
        'label' => 'Product',
        'url'   => ['/admin/product/index'],
    ],
    [
        'label' => 'Product category',
        'url'   => ['/admin/product-category/index'],
    ],
    [
        'label' => 'Promocode',
        'url'   => ['/admin/promocode/index'],
    ],
];

$rightItems = [
    [
        'label' => '&#128722; Cart',
        'url'   => ['/shop/cart/index'],
    ],
    [
        'label'   => 'Signup',
        'url'     => ['/signup/index'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label'   => 'Login',
        'url'     => ['/auth/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label'       => 'Logout (' . Html::encode(Yii::$app->user->identity?->username ?? '') . ')',
        'url'         => ['/auth/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class'       => 'nav-link logout',
        ],
        'visible'     => !Yii::$app->user->isGuest,
    ],
];


?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => Html::img('@web/images/bootstrap-logo.svg', ['width' => '30', 'height' => '24', 'class' => "d-inline-block align-text-top"]) . ' BETA Shop',
            'brandUrl'   => ['/shop/site/index'],
            'options'    => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top'],
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options'      => ['class' => 'navbar-nav me-auto'],
            'encodeLabels' => false,
            'items'        => $leftItems,
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options'      => ['class' => 'navbar-nav ms-auto'],
            'encodeLabels' => false,
            'items'        => $rightItems,
        ],
    ) ?>
    <?= Html::button(
        '&#127769;',
        [
            'id'         => 'theme-toggle',
            'class'      => 'btn btn-link nav-link fs2-5',
            'aria-label' => 'Switch to dark mode',
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
