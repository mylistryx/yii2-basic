<?php

namespace app\components\rbac;

use yii\console\controllers\MigrateController as BaseMigrateController;

class RbacController extends BaseMigrateController
{
    public $migrationTable = 'migration_rbac';
    public $migrationPath = [
        '@app/migrations/rbac',
        '@yii/rbac/migrations/',
    ];
    public $templateFile = '@app/components/rbac/views/migration.php';
    public $generatorTemplateFiles = [
//        'create_table'    => '@app/components/migrations/views/createTableMigration.php',
//        'drop_table'      => '@app/components/migrations/views/dropTableMigration.php',
//        'add_column'      => '@app/components/migrations/views/addColumnMigration.php',
//        'drop_column'     => '@app/components/migrations/views/dropColumnMigration.php',
//        'create_junction' => '@app/components/migrations/views/createTableMigration.php',
    ];
}
