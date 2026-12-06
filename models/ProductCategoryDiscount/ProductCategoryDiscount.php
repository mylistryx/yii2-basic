<?php
namespace app\models\Discount;

use app\components\db\ActiveRecord;
use app\components\enums\TablesEnumInterface;
use app\enums\Tables;
use yii\helpers\ArrayHelper;

class ProductCategoryDiscount extends ActiveRecord
{
    public static ?TablesEnumInterface $table = Tables::Present;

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
