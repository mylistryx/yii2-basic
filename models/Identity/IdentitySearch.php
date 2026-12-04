<?php

namespace app\models\Identity;

use yii\data\ActiveDataProvider;

class IdentitySearch extends Identity
{
    public function rules(): array
    {
        return [
            [['id', 'username', 'email'], 'string'],
        ];
    }

    public function search(array $params = []): ActiveDataProvider
    {
        $query = Identity::find();
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, '');

        if ($this->validate()) {
            $query->andFilterWhere(['id' => $this->id]);
            $query->andFilterWhere(['like', 'username', $this->username]);
            $query->andFilterWhere(['like', 'email', $this->email]);
        }

        return $dataProvider;
    }
}
