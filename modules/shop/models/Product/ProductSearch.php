<?php

namespace app\modules\shop\models\Product;

use app\modules\shop\models\cartProduct\CartProduct;
use yii\data\ActiveDataProvider;

class ProductSearch extends CartProduct
{
    public function rules(): array
    {
        return [];
    }

    public function search($params = []): ActiveDataProvider
    {
        $query = Product::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, '');

        if (!$this->validate()) {
            $query->where('0=1');
        }

        return $dataProvider;
    }
}
