<?php

namespace app\models\Product;

use app\components\db\ActiveRecord;
use app\enums\ShopTables;
use app\models\ProductCategory;
use app\models\ProductCategoryProduct\ProductCategoryProduct;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;

/**
 * @property string $id
 * @property string $name
 * @property null|string $description
 * @property integer $price
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read string $shortName
 */
class Product extends ActiveRecord
{
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';

    public static function tableName(): string
    {
        return ShopTables::Product->value;
    }

    public function getShortName(): string
    {
        $maxLength = 90;
        $length = mb_strlen($this->name);
        $short = mb_substr($this->name, 0, $maxLength);
        if ($length > $maxLength) $short .= '...';
        return $short;
    }

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), []);
    }

    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), []);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    public static function find(): ProductQuery
    {
        return new ProductQuery(static::class);
    }

    public function getProductCategoryProducts(): ActiveQuery
    {
        return $this->hasMany(ProductCategoryProduct::class, ['product_id' => 'id']);
    }

    public function getProductCategories(): ActiveQuery
    {
        return $this->hasMany(ProductCategory::class, ['product_id' => 'id'])->via('ProductCategoryProduct');
    }
}
