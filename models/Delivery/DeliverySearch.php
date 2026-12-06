<?php

namespace app\models\Delivery;

use yii\data\ActiveDataProvider;

class DeliverySearch extends Delivery
{
    public function rules(): array
    {
        return [];
    }

    public function search($params = []): ActiveDataProvider
    {
        $query = Delivery::find();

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
