<?php

declare(strict_types=1);

namespace app\tests\Unit\Models;

use app\fixtures\IdentityFixture;
use app\forms\LoginForm;
use app\tests\Support\UnitTester;
use Codeception\Test\Unit;
use Yii;
use yii\base\InvalidConfigException;
use yii\di\NotInstantiableException;

use function codecept_data_dir;
use function getSecurity;

final class LoginFormTest extends Unit
{
    protected UnitTester $tester;

    public function _before(): void
    {
        $this->tester->haveFixtures(
            [
                'identity' => [
                    'class'    => IdentityFixture::class,
                    'dataFile' => codecept_data_dir() . 'identity.php',
                ],
            ],
        );
    }

    private $_model;

    protected function _after(): void
    {
        Yii::$app->user->logout();
    }

    /**
     * @throws NotInstantiableException
     * @throws InvalidConfigException
     */
    public function testLoginNoUser(): void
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
    public function testLoginWrongPassword(): void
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
    public function testLoginCorrect(): void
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
