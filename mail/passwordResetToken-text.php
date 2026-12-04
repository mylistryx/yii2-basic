<?php

/**
 * @var View $this
 * @var \app\models\Identity\Identity $identity
 */

use app\models\Identity\Identity;
use yii\web\View;

$resetLink = Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $identity->password_reset_token]);
?>
Hello <?= $identity->username ?>,

Follow the link below to reset your password:

<?= $resetLink ?>
