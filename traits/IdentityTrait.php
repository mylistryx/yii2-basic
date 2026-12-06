<?php

namespace app\traits;

use app\models\Identity\Identity;
use yii\base\Exception;

/**
 * @see Identity
 *
 * @property-read $authKey
 * @see self::getAuthKey()
 *
 * @property-write $password
 * @see self::setPassword()
 */
trait IdentityTrait
{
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

    public static function findIdentity($id): ?static
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null): ?static
    {
        return static::findOne(['access_token' => $token]);
    }

    public static function findByVerificationToken(string $token): ?Identity
    {
        return static::findOne(['verification_token' => $token]);
    }

    public static function findByPasswordResetToken(string $token): ?Identity
    {
        return static::findOne(['password_reset_token' => $token]);
    }

    public static function findByUsername(string $username): ?static
    {
        return static::findOne(['username' => $username]);
    }

    public static function findByEmail(string $email): ?static
    {
        return static::findOne(['email' => $email]);
    }
}
