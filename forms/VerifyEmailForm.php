<?php

namespace app\forms;

use app\components\forms\Form;
use app\models\Identity\Identity;
use yii\helpers\ArrayHelper;

class VerifyEmailForm extends Form
{
    private bool $identityLoaded = false;
    private ?Identity $identity = null;

    public function __construct(public readonly string $token, $config = [])
    {
        parent::__construct($config);
    }

    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), []);
    }

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
            ['token', 'validateToken'],
        ]);
    }

    /**
     * ToDo: Check token expiration and create resend token action
     * ToDo: Move tokens to standalone table
     */
    public function validateToken($attribute, $param): void
    {
        $identity = $this->getIdentity();
        if (!$identity) {//} or $identity->verification_token !== $this->$attribute) {
            $this->addError($attribute, 'Invalid token.');
        }
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    public function getIdentity(): ?Identity
    {
        if (!$this->identityLoaded) {
            $this->identity = Identity::findByVerificationToken($this->token);
            $this->identityLoaded = true;
        }

        return $this->identity;
    }

    public function verifyEmail(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $this->identity->verification_token = null;
        $this->identity->save(false);

        return true;
    }
}
