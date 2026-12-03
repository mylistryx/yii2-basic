<?php

declare(strict_types=1);

namespace app\tests\Acceptance;

use app\fixtures\IdentityFixture;
use app\tests\Support\AcceptanceTester;
use yii\helpers\Url;

use function codecept_data_dir;

final class LoginCest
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

    public function ensureThatLoginWorks(AcceptanceTester $I)
    {
        $I->amOnPage(Url::toRoute('/auth/login'));
        $I->see('Login', 'h1');

        $I->amGoingTo('try to login with correct credentials');
        $I->fillField('input[name="LoginForm[username]"]', 'admin');
        $I->fillField('input[name="LoginForm[password]"]', 'admin');
        $I->click('login-button');

        $I->expectTo('see user info');
        $I->see('Logout');
    }
}
