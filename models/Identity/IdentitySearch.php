<?php

namespace app\models\Identity;

use yii\data\ActiveDataProvider;

/**
 * @inheritDoc
 */
class IdentitySearch extends Identity
{
    public function rules(): array
    {
        return [
            [['id', 'username', 'email', 'access_token', 'password_reset_token', 'verification_token', 'created_at', 'updated_at'], 'string'],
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
            $query->where('0=1');
        }

        $query->andFilterWhere(['id' => $this->id]);
        $query->andFilterWhere(['like', 'username', $this->username]);
        $query->andFilterWhere(['like', 'email', $this->email]);
        $query->andFilterWhere(['like', 'access_token', $this->access_token]);
        $query->andFilterWhere(['like', 'password_reset_token', $this->password_reset_token]);
        $query->andFilterWhere(['like', 'verification_token', $this->verification_token]);
        $query->andFilterWhere(['like', 'created_at', $this->created_at]);
        $query->andFilterWhere(['like', 'updated_at', $this->updated_at]);

        return $dataProvider;
    }
}
