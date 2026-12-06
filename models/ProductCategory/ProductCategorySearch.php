<?php

namespace app\models\ProductCategory;

use app\components\enums\TablesEnumInterface;
use app\models\ProductCategory;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;

/**
 * @inheritDoc
 */
class ProductCategorySearch extends ProductCategory
{
    public function rules(): array
    {
        return [
            [['id', 'parent_id', 'name', 'description', 'created_at', 'updated_at'], 'string'],
            ['is_active', 'boolean'],
        ];
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    public function search(array $params = []): ActiveDataProvider
    {
        $query = ProductCategory::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, '');

        if (!$this->validate()) {
            $query->where('0=1');
        }

        $query->andFilterWhere(['like', 'id', $this->id]);
        $query->andFilterWhere(['like', 'parent_id', $this->parent_id]);
        $query->andFilterWhere(['like', 'name', $this->name]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        $query->andFilterWhere(['like', 'created_at', $this->created_at]);
        $query->andFilterWhere(['like', 'updated_at', $this->updated_at]);
        $query->andFilterWhere(['is_active' => $this->is_active]);

        return $dataProvider;
    }
}
