<?php

namespace app\models\ProductCategoryProduct;

use app\components\db\ActiveRecord;
use app\components\enums\TablesEnumInterface;
use app\enums\Tables;
use app\models\Product\Product;
use app\models\ProductCategory;
use yii\helpers\ArrayHelper;

class ProductCategoryProduct extends ActiveRecord
{
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';

    public static TablesEnumInterface $table = Tables::ProductCategoryProduct;

    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), []);
    }

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), []);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }
}
