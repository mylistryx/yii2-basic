<?php

namespace app\controllers;

use app\components\controllers\WebController;
use app\forms\SignupForm;
use app\forms\VerifyEmailForm;
use Yii;
use yii\mail\MailerInterface;
use yii\web\Response;

final class SignupController extends WebController
{
    public function __construct($id, $module, private readonly MailerInterface $mailer, $config = [])
    {
        parent::__construct($id, $module, $config);
    }

    public function actionIndex(): Response
    {
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post()) && $model->requestSignup($this->mailer)) {
            $this->success('Signup successful. Follow email instructions.');
            return $this->goHome();
        }

        return $this->render('index', [
            'model' => $model,
        ]);
    }

    public function actionVerifyEmail(string $token): Response
    {
        $model = new VerifyEmailForm($token);

        if ($model->verifyEmail()) {
            $this->success('Your email has been confirmed!');
        } else {
            $this->error('Sorry, we are unable to verify email address.');
        }

        return $this->goHome();
    }
}
