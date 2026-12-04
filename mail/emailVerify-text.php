<?php

/**
 * @var View $this
 * @var \app\models\Identity\Identity $identity
 */

use app\models\Identity\Identity;
use yii\web\View;

$verifyLink = Yii::$app->urlManager->createAbsoluteUrl(['/signup/verify-email', 'token' => $identity->verification_token]);
?>
Hello <?= $identity->username ?>,

Follow the link below to verify your email:

<?= $verifyLink ?>
