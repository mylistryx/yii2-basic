<?php

declare(strict_types=1);

namespace app\tests\Unit;

use app\controllers\AuthController;
use app\fixtures\IdentityFixture;
use app\models\Identity\Identity;
use app\tests\Support\UnitTester;
use Codeception\Test\Unit;
use Yii;
use yii\base\InvalidConfigException;
use yii\di\NotInstantiableException;
use yii\web\View;
use function codecept_data_dir;
use function getSecurity;

final class LoginTest extends Unit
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

    /**
     * @throws NotInstantiableException
     * @throws InvalidConfigException
     */
    public function testRenderLoginWrongUsername(): void
    {
        $controller = new AuthController(
            'auth',
            Yii::$app,
            getSecurity(),
        );

        $view = new View(['context' => $controller]);

        $identity = Identity::findIdentity(101);

        Yii::$app->user->login($identity);

        $controller->actionLogin();

        self::assertStringNotContainsString(
            'Logout (admin)',
            $view->render('//layouts/main.php', ['content' => 'Hello World°']),
            'Failed asserting that the logout link is not rendered for a wrong username.',
        );
    }
}
