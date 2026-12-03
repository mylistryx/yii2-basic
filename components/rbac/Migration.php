<?php

namespace app\components\rbac;

use yii\base\InvalidConfigException;
use yii\di\Instance;
use yii\rbac\ManagerInterface;

class Migration extends \yii\db\Migration
{
    public string|ManagerInterface $authManager = 'authManager';

    /**
     * @throws InvalidConfigException
     */
    public function init(): void
    {
        parent::init();
        $this->authManager = Instance::ensure($this->authManager, ManagerInterface::class);
    }
}
