<?php

namespace app\models\Product;

use app\models\CartProduct\CartProduct;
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
