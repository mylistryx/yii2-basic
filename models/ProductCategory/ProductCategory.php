<?php

namespace app\models;

use app\components\db\ActiveRecord;
use app\components\enums\TablesEnumInterface;
use app\enums\Tables;
use app\models\ProductCategory\ProductCategoryQuery;
use yii\helpers\ArrayHelper;

/**
 * @property string $id
 * @property null|string $parent_id
 * @property string $name
 * @property null|string $description
 * @property bool $is_active
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ProductCategory|null $ParentProductCategory
 */
class ProductCategory extends ActiveRecord
{
    public static ?TablesEnumInterface $table = Tables::ProductCategory;
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';
    public string|false $isActiveAttribute = 'is_active';

    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), [
            ['name', 'required'],
            ['name', 'string', 'max' => 255],
            ['description', 'string', 'skipOnEmpty' => true],
            ['parent_id', 'string', 'skipOnEmpty' => true],
            ['parent_id', 'exist', 'skipOnEmpty' => true, 'targetClass' => ProductCategory::class, 'targetAttribute' => 'id'],
        ]);
    }

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), []);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    public static function find(): ProductCategoryQuery
    {
        return new ProductCategoryQuery(static::class);
    }
}
