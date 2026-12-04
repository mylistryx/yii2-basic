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
use yii\web\IdentityInterface;
use yii\web\View;
use function codecept_data_dir;
use function getSecurity;

final class LogoutTest extends Unit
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
    public function testRenderLogoutLinkWhenUserIsLoggedIn(): void
    {
        $user = Identity::findIdentity('100');

        $controller = new AuthController(
            'auth',
            Yii::$app,
            getSecurity(),
        );

        $view = new View(['context' => $controller]);

        self::assertNotNull(
            $user,
            "Failed asserting that the user identity with ID '100' exists.",
        );
        self::assertInstanceOf(
            IdentityInterface::class,
            $user,
            "Failed asserting that the identity is an instance of 'Identity' class.",
        );

        Yii::$app->user->login($user);

        $html = $view->render('//layouts/main.php', ['content' => 'Hello World°']);

        self::assertStringContainsString(
            'Logout (admin)',
            $html,
            'Failed asserting that the logout link is rendered for a logged-in user.',
        );
        self::assertStringContainsString(
            'data-method="post"',
            $html,
            'Failed asserting that the logout link uses POST method.',
        );

        $controller->actionLogout();

        $html = $view->render('//layouts/main.php', ['content' => 'Hello World°']);

        self::assertStringNotContainsString(
            'Logout (admin)',
            $html,
            'Failed asserting that the logout link is not rendered after logout.',
        );
    }
}
