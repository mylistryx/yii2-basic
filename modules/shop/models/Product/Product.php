<?php

namespace app\modules\shop\models\Product;

use app\components\db\ActiveRecord;
use app\modules\shop\enums\ShopTables;
use yii\helpers\ArrayHelper;

/**
 * @property int $id
 * @property string $name
 * @property-read string $shortName
 * @property float $price
 * @property-read float $priceFormated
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

    public function getPriceFormated(): string
    {
        return number_format($this->price, 2, '.', ' ');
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

    public function relations(): array
    {
        return ArrayHelper::merge(parent::relations(), []);
    }

    public static function find(): ProductQuery
    {
        return new ProductQuery(static::class);
    }
}
