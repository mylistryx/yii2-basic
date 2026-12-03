<?php

declare(strict_types=1);

namespace app\tests\Unit;

use app\controllers\AuthController;
use app\fixtures\IdentityFixture;
use app\models\Identity;
use Codeception\Test\Unit;
use Yii;
use yii\base\InvalidConfigException;
use yii\di\NotInstantiableException;
use yii\web\View;
use function codecept_data_dir;
use function getSecurity;

final class LoginTest extends Unit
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
