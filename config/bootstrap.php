<?php

use yii\base\InvalidConfigException;
use yii\base\Security;
use yii\di\NotInstantiableException;
use yii\mail\MailerInterface;
use yii\symfonymailer\Mailer;

$container = Yii::$container;

$container->setSingleton(MailerInterface::class, [
    'class' => Mailer::class,
    'useFileTransport' => true,
    'viewPath' => '@app/mail',
]);

/** Facades */

if (!function_exists('getSecurity')) {
    /**
     * @throws NotInstantiableException
     * @throws InvalidConfigException
     */
    function getSecurity(): Security
    {
        return Yii::$container->get(Security::class);
    }
}
