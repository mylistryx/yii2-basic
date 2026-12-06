<?php

namespace app\models\Order;

use yii\data\ActiveDataProvider;

class LegalSearch extends Legal
{
    public function rules(): array
    {
        return [];
    }

    public function search($params = []): ActiveDataProvider
    {
        $query = Legal::find();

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
