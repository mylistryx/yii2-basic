<?php

namespace app\components\migrations;

use \yii\console\controllers\MigrateController as BaseMigrateController;

class MigrateController extends BaseMigrateController
{
    public $migrationTable = 'migration';
    public $migrationPath = ['@app/migrations/db'];
    public $templateFile = '@app/components/migrations/views/migration.php';
    public $generatorTemplateFiles = [
        'create_table'    => '@app/components/migrations/views/createTableMigration.php',
        'drop_table'      => '@app/components/migrations/views/dropTableMigration.php',
        'add_column'      => '@app/components/migrations/views/addColumnMigration.php',
        'drop_column'     => '@app/components/migrations/views/dropColumnMigration.php',
        'create_junction' => '@app/components/migrations/views/createTableMigration.php',
    ];
}
