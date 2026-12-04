<?php

namespace app\modules\shop\models\Cart;

use yii\data\ActiveDataProvider;

class CartSearch extends Cart
{
    public function rules(): array
    {
        return [];
    }

    public function search($params = []): ActiveDataProvider
    {
        $query = Cart::find();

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
