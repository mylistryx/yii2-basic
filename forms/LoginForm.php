<?php

declare(strict_types=1);

namespace app\forms;

use app\components\forms\Form;
use app\models\Identity\Identity;
use Yii;
use yii\base\Security;

class LoginForm extends Form
{
    public string $username = '';
    public string $password = '';
    public bool $rememberMe = true;
    private Identity|null $_identity = null;
    private bool $_identityLoaded = false;

    public function __construct(private readonly Security $security, $config = [])
    {
        parent::__construct($config);
    }

    /**
     * @return array the validation rules.
     */
    public function rules(): array
    {
        return [
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword(string $attribute, array|null $params): void
    {
        if (!$this->hasErrors()) {
            $user = $this->getIdentity();

            if (!$user || !$this->security->validatePassword($this->password, $user->password_hash)) {
                $this->addError($attribute, 'Incorrect username or password.');
            }
        }
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function login(): bool
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getIdentity(), $this->rememberMe ? Yii::$app->params['identity.rememberMeDuration'] : 0);
        }

        return false;
    }

    /**
     * @return Identity|null
     */
    public function getIdentity(): Identity|null
    {
        if (!$this->_identityLoaded) {
            $this->_identity = Identity::findByUsername($this->username);
            $this->_identityLoaded = true;
        }

        return $this->_identity;
    }
}
