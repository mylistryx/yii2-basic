<?php

declare(strict_types=1);

namespace app\tests\Unit\Models;

use app\fixtures\IdentityFixture;
use app\forms\LoginForm;
use Codeception\Test\Unit;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\Security;
use yii\di\NotInstantiableException;
use function codecept_data_dir;
use function getSecurity;

final class LoginFormTest extends Unit
{
    public function _fixtures(): array
    {
        return [
            'user' => [
                'class'    => IdentityFixture::class,
                'dataFile' => codecept_data_dir() . 'identity.php',
            ],
        ];
    }

    private $_model;

    protected function _after()
    {
        Yii::$app->user->logout();
    }

    /**
     * @throws NotInstantiableException
     * @throws InvalidConfigException
     */
    public function testLoginNoUser()
    {
        $this->_model = new LoginForm(
            getSecurity(),
            [
                'username' => 'not_existing_username',
                'password' => 'not_existing_password',
            ],
        );

        verify($this->_model->login())->false();
        verify(Yii::$app->user->isGuest)->true();
    }

    /**
     * @throws NotInstantiableException
     * @throws InvalidConfigException
     */
    public function testLoginWrongPassword()
    {
        $this->_model = new LoginForm(
            getSecurity(),
            [
                'username' => 'demo',
                'password' => 'wrong_password',
            ],
        );

        verify($this->_model->login())->false();
        verify(Yii::$app->user->isGuest)->true();
        verify($this->_model->errors)->arrayHasKey('password');
    }

    /**
     * @throws NotInstantiableException
     * @throws InvalidConfigException
     */
    public function testLoginCorrect()
    {
        $this->_model = new LoginForm(
            getSecurity(),
            [
                'username' => 'demo',
                'password' => 'demo',
            ],
        );

        verify($this->_model->login())->true();
        verify(Yii::$app->user->isGuest)->false();
        verify($this->_model->errors)->arrayHasNotKey('password');
    }
}
