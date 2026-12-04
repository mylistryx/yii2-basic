<?php

/**
 * @var View $this
 * @var CartProductSearch $searchModel
 * @var ActiveDataProvider $dataProvider
 */

use app\modules\shop\models\CartProduct\CartProductSearch;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use yii\web\View;

$this->title = 'Shop cart';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Learn more about this Yii2-powered application.';
$this->params['meta_keywords'] = 'yii, yii2, about, php, framework';
?>
<div class="site-about d-flex align-items-center justify-content-center text-center">
    <div class="shop-cart-index mx-auto">
        <?= $this->render('_grid.php', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
        ]) ?>
    </div>
</div>
