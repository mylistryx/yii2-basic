<?php

namespace app\controllers\shop;

use app\models\CartProduct\CartProductSearch;
use app\modules\shop\components\controllers\ShopController;
use app\services\services\CartProductService;
use app\services\services\CartService;
use app\services\services\ProductService;
use Throwable;
use Yii;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Response;

final class CartController extends ShopController
{

    public function __construct(
        $id,
        $module,
        private readonly CartService $cartService,
        private readonly ProductService $productService,
        private readonly CartProductService $cartProductService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ]);
    }

    public function actionIndex(): Response
    {
        $searchModel = new CartProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionAdd(int $id): Response
    {
        try {
            $cart = $this->cartService->getCartByIdentity(Yii::$app->user->identity);
            $product = $this->productService->getProductById($id);
            $this->cartProductService->add($cart, $product);
            $this->success('Product :productName added to cart', null, ['productName' => $product->name]);
        } catch (Throwable $e) {
            $this->error('Error: :message', null, [':message' => $e->getMessage()]);
        }

        return $this->redirect(['cart/index']);
    }

    public function actionRemove(int $id): Response
    {
        try {
            $cart = $this->cartService->getCartByIdentity(Yii::$app->user->identity);
            $product = $this->productService->getProductById($id);
            $this->cartProductService->removeAll($cart, $product);
            $this->success('Product :productName removed from cart', null, ['productName' => $product->name]);
        } catch (Throwable $e) {
            $this->error('Error: :message', null, [':message' => $e->getMessage()]);
        }

        return $this->redirect(['cart/index']);
    }

    public function actionRemoveOne(int $id): Response
    {
        try {
            $cart = $this->cartService->getCartByIdentity(Yii::$app->user->identity);
            $product = $this->productService->getProductById($id);
            $this->cartProductService->removeOne($cart, $product);
            $this->success('Product :productName added to cart', null, ['productName' => $product->name]);
        } catch (Throwable $e) {
            $this->error('Error: :message', null, [':message' => $e->getMessage()]);
        }

        return $this->redirect(['cart/index']);
    }

    public function actionClear(): Response
    {
        try {
            $cart = $this->cartService->getCartByIdentity(Yii::$app->user->identity);
            $this->cartService->clearCart($cart);
        } catch (Throwable $e) {
            $this->error('Error: :message', null, [':message' => $e->getMessage()]);
        }

        return $this->redirect(['cart/index']);
    }

    /**
     * @throws Throwable
     */
    public function actionCheckout(): Response
    {
        $cart = $this->cartService->getCartByIdentity(Yii::$app->user->identity);
        $this->cartService->checkOut($cart);
    }
}
