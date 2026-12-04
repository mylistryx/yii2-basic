<?php

/**
 * @var View $this
 * @var Product[]|array $products
 */

use app\modules\shop\models\Product\Product;
use yii\bootstrap5\Html;
use yii\web\View;

$this->title = 'Shop';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Learn more about this Yii2-powered application.';
$this->params['meta_keywords'] = 'yii, yii2, about, php, framework';
?>
<div class="shop-site-index d-flex align-items-center justify-content-center text-center">
    <div class="row">
        <?php foreach ($products as $product): ?>
        <div class="col-4 col-4 p-2">
            <div class="card">
                <?= Html::img('@web/shop/'.$product->id . '.webp', ['class' => 'card-img-top', 'alt' => $product->name]) ?>
                <div class="card-body">
                    <h5 class="card-title mb-1" style="height: 5cap; overflow: clip"><?= $product->shortName ?></h5>
<!--                    <a href="#" class="btn btn-primary mt-2">Go somewhere</a>-->
                    <h3><?= $product->priceFormated ?>Р</h3>
                    <?= Html::a('Add to cart', ['/shop/cart/add', 'id' => $product->id], ['class' => 'btn btn-primary mt-2']) ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
