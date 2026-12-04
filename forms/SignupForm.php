<?php

namespace app\forms;

use app\components\forms\Form;
use app\models\Identity\Identity;
use Yii;
use yii\base\InvalidConfigException;
use yii\db\Exception;
use yii\di\NotInstantiableException;
use yii\helpers\ArrayHelper;
use yii\mail\MailerInterface;
use function getSecurity;

class SignupForm extends Form
{
    public string $username = '';
    public string $email = '';
    public string $password = '';

    public function behaviors(): array
    {
        return ArrayHelper::merge(parent::behaviors(), []);
    }

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
            [['username', 'email', 'password'], 'required'],
            ['email', 'email'],
            [
                'password',
                'string',
                'min' => Yii::$app->params['identity.passwordMinLength'],
                'max' => Yii::$app->params['identity.passwordMaxLength'],
            ],
            ['username', 'unique', 'targetClass' => Identity::class, 'targetAttribute' => 'username'],
            ['email', 'unique', 'targetClass' => Identity::class, 'targetAttribute' => 'email'],
        ]);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), []);
    }

    /**
     * @throws NotInstantiableException
     * @throws Exception
     * @throws InvalidConfigException
     * @throws \yii\base\Exception
     */
    public function requestSignup(MailerInterface $mailer): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $identity = new Identity([
            'username'           => $this->username,
            'email'              => $this->email,
            'password'           => $this->password,
            'verification_token' => getSecurity()->generateRandomString(),
        ]);

        if (!$identity->save()) {
            return false;
        }

        return $mailer->compose(
            ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
            ['identity' => $identity],
        )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();

    }
}
