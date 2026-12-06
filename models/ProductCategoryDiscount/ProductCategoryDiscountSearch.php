<?php

namespace app\models\Discount;

use yii\data\ActiveDataProvider;

class ProductCategoryDiscountSearch extends ProductCategoryDiscount
{
    public function rules(): array
    {
        return [];
    }

    public function search($params = []): ActiveDataProvider
    {
        $query = ProductCategoryDiscount::find();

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
