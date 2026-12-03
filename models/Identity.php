<?php

declare(strict_types=1);

namespace app\models;

use app\components\db\ActiveRecord;
use yii\base\Exception;
use yii\base\InvalidConfigException;
use yii\di\NotInstantiableException;
use yii\web\IdentityInterface;

/**
 * @property int|string $id
 * @property string $username
 * @property string $email
 * @property string $password_hash
 * @property string $auth_key
 * @property string $access_token
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read $authKey
 * @see self::getAuthKey()
 *
 * @property-write $password
 * @see self::setPassword()
 */
class Identity extends ActiveRecord implements IdentityInterface
{
    public string|false $createdAtAttribute = 'created_at';
    public string|false $updatedAtAttribute = 'updated_at';

    public static function findIdentity($id): ?static
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null): ?static
    {
        return static::findOne(['access_token' => $token]);
    }

    public static function findByUsername(string $username): ?static
    {
        return static::findOne(['username' => $username]);
    }

    public static function findByEmail(string $email): ?static
    {
        return static::findOne(['email' => $email]);
    }

    public function getId(): int|string
    {
        return $this->id;
    }

    public function getAuthKey(): string
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->authKey === $authKey;
    }

    /**
     * @throws Exception
     */
    public function setPassword(string $password): void
    {
        $this->password_hash = getSecurity()->generatePasswordHash($password);
    }

    /**
     * @throws NotInstantiableException
     * @throws InvalidConfigException
     */
    public function validatePassword(string $password): bool
    {
        return getSecurity()->validatePassword($password, $this->password_hash);
    }
}
