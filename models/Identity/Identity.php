<?php

declare(strict_types=1);

namespace app\models\Identity;

use app\components\db\ActiveRecord;
use app\components\enums\TablesEnumInterface;
use app\enums\Tables;
use app\models\Cart\Cart;
use app\traits\IdentityTrait;
use yii\base\Exception;
use yii\base\InvalidConfigException;
use yii\db\ActiveQuery;
use yii\di\NotInstantiableException;
use yii\helpers\ArrayHelper;
use yii\web\IdentityInterface;

/**
 * @property string $id
 * @property string $username
 * @property string $email
 * @property string $password_hash
 * @property string $auth_key
 * @property string $access_token
 * @property null|string $verification_token
 * @property null|string $password_reset_token
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read Cart|null $cart
 * @see self::getCart()
 */
class Identity extends ActiveRecord implements IdentityInterface
{
    use IdentityTrait;

    public static ?TablesEnumInterface $table = Tables::Identity;
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';

    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), []);
    }

    /**
     * @throws NotInstantiableException
     * @throws InvalidConfigException
     * @throws Exception
     */
    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
            [['name', 'email', 'password_hash'], 'required'],
            ['name', 'string', 'min' => 2, 'max' => 15],
            ['password_hash', 'string', 'min' => 8, 'max' => 255],
            ['email', 'email'],
            ['auth_key', 'default', 'value' => getSecurity()->generateRandomString()],
            ['access_token', 'default', 'value' => getSecurity()->generateRandomString()],
        ]);
    }

    public static function find(): IdentityQuery
    {
        return new IdentityQuery(self::class);
    }

    public function getCart(): ActiveQuery
    {
        return $this->hasOne(Cart::class, ['id' => 'identity_id']);
    }
}
