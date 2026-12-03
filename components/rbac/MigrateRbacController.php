<?php

namespace app\components\rbac;

use yii\console\controllers\MigrateController as BaseMigrateController;

class MigrateRbacController extends BaseMigrateController
{
    public $migrationTable = '{{%rbac}}';
    public $migrationPath = '@app/rbac';
    public $templateFile = '@app/components/rbac/views/rbac.php';
    public $generatorTemplateFiles = [
//        'create_table'    => '@app/components/migrations/views/createTableMigration.php',
//        'drop_table'      => '@app/components/migrations/views/dropTableMigration.php',
//        'add_column'      => '@app/components/migrations/views/addColumnMigration.php',
//        'drop_column'     => '@app/components/migrations/views/dropColumnMigration.php',
//        'create_junction' => '@app/components/migrations/views/createTableMigration.php',
    ];
}
