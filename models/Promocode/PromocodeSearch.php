<?php

namespace app\models\Promocode;

use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;

/**
 * @inheritDoc
 */
class PromocodeSearch extends Promocode
{
    public function rules(): array
    {
        return [
            [['id', 'code', 'starts_at', 'expires_at', 'created_at', 'updated_at'], 'string'],
            [['value', 'minimal'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    public function search($params = []): ActiveDataProvider
    {
        $query = Promocode::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, '');

        if (!$this->validate()) {
            $query->where('0=1');
        }

        $query->andFilterWhere(['like', 'id', $this->id]);
        $query->andFilterWhere(['like', 'code', $this->code]);
        $query->andFilterWhere(['value', $this->value]);
        $query->andFilterWhere(['minimal', $this->minimal]);
        $query->andFilterWhere(['like', 'starts_at', $this->starts_at]);
        $query->andFilterWhere(['like', 'expires_at', $this->expires_at]);
        $query->andFilterWhere(['like', 'created_at', $this->created_at]);
        $query->andFilterWhere(['like', 'updated_at', $this->updated_at]);

        return $dataProvider;
    }
}
