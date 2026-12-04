<?php

namespace app\console\controllers;

use app\components\controllers\ConsoleController;
use app\models\Identity\Identity;
use Throwable;
use yii\base\Exception;
use yii\base\InvalidConfigException;
use yii\console\ExitCode;
use yii\db\StaleObjectException;
use yii\di\NotInstantiableException;
use yii\helpers\Console;

final class IdentityController extends ConsoleController
{
    public $color = true;
    public function actionIndex(): int
    {
        $this->clear();
        $i = 0;
        foreach (Identity::find()->all() as $identity) {
            $this->dumpModel($identity);
            $i++;
        }
        $this->strip();
        $this->green("Total items: $i");

        return ExitCode::OK;
    }

    public function actionView(int $id): int
    {
        if ($identity = Identity::findOne($id)) {
            $this->dumpModel($identity);
        } else {
            $this->error('Item not found');
        }
        return ExitCode::OK;
    }

    /**
     * @throws Throwable
     * @throws StaleObjectException
     */
    public function actionDelete(int $id): int
    {
        if ($identity = Identity::findOne($id)) {
            $this->dumpModel($identity);
            if ($this->confirm("Are you sure you want to delete this item?")) {
                $identity->delete();
                $this->blue('Item has been deleted.');
            }
        } else {
            $this->error('Item not found');
        }

        return ExitCode::OK;
    }

    /**
     * @throws NotInstantiableException
     * @throws Exception
     * @throws InvalidConfigException
     */
    public function actionCreate(): int
    {
        $username = $this->prompt('Username:', ['required' => true]);
        $email = $this->prompt('Email:', ['required' => true]);
        $password = $this->prompt('Password:', ['required' => true]);
        $accessToken = $this->prompt('Access Token:', ['required' => false, 'default' => getSecurity()->generateRandomString()]);
        $authKey = $this->prompt('Auth Key:', ['required' => false, 'default' => getSecurity()->generateRandomString()]);

        $identity = new Identity([
            'username'     => $username,
            'email'        => $email,
            'password'     => $password,
            'access_token' => $accessToken,
            'auth_key'     => $authKey,
        ]);

        if (!$identity->save()) {
            $this->error(Console::errorSummary($identity));
        } else {
            $this->clear();
            $this->dumpModel($identity);
            $this->strip();
            $this->green('OK' . PHP_EOL);
        }

        return ExitCode::OK;
    }
}
