<?php

namespace app\models\ProductCategoryProduct;

use app\components\db\ActiveRecord;
use app\components\enums\TablesEnumInterface;
use app\enums\Tables;
use app\models\Product\Product;
use app\models\ProductCategory;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;

/**
 * @property string $product_id
 * @property string $product_category_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Product $product
 * @see self::getProduct()
 *
 * @property ProductCategory $productCategory
 * @see self::getProductCategory()
 */
class ProductCategoryProduct extends ActiveRecord
{
    public static ?TablesEnumInterface $table = Tables::ProductCategoryProduct;
    public string|false $createdAtAttribute = 'created_at';

    public string|false $updatedAtAttribute = 'updated_at';

    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), [
            [['product_id', 'product_category_id'], 'required'],
            ['product_id', 'exist', 'targetRelation' => 'product'],
            ['product_category_id', 'exist', 'targetRelation' => 'productCategory'],
        ]);
    }

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
            [['product_id', 'product_category_id'], 'required'],
            ['product_id', 'exist', 'targetClass' => Product::class, 'targetAttribute' => 'id'],
            ['product_category_id', 'exist', 'targetClass' => ProductCategory::class, 'targetAttribute' => 'id'],
        ]);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    public function getProduct(): ActiveQuery
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    public function getProductCategory(): ActiveQuery
    {
        return $this->hasOne(ProductCategory::class, ['id' => 'product_category_id']);
    }
}
