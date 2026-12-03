<?php

namespace app\components\migrations;

use app\enums\Tables;
use yii\db\ColumnSchemaBuilder;

use function is_array;
use function mb_ucfirst;
use function sprintf;
use function ucfirst;

class Migration extends \yii\db\Migration
{
    public function uuid(): ColumnSchemaBuilder
    {
        return $this->string(36);
    }

    public function uuidPK(): ColumnSchemaBuilder
    {
        return $this->string(36)->notNull()->append('PRIMARY KEY');
    }

    public function addFK(Tables $fromTable, Tables $toTable, ?string $onDelete = null, ?string $onUpdate = null): void
    {
        $this->addForeignKey(
            $this->generateFkName($fromTable, $toTable),
            $fromTable->value,
            sprintf('%s_id', $toTable->value),
            $toTable->value,
            'id',
            $onDelete,
            $onUpdate,
        );
    }

    public function dropFk(Tables $table, Tables $relatedTable): void
    {
        $this->dropForeignKey(
            $this->generateFkName($table, $relatedTable),
            $table->value,
        );
    }

    protected function generateFkName(Tables $table, Tables $relatedTable): string
    {
        return sprintf(
            'FK_%s_%sId__%s_Id',
            $table->name,
            $relatedTable->name,
            $relatedTable->name,
        );
    }

    public function createIdx(Tables $table, string|array $column, bool $unique = false): void
    {
        $idxName = $this->generateIndexName($table, $column, $unique);
        parent::createIndex($idxName, $table->value, $column, $unique);
    }

    public function dropIdx(Tables $table, string|array $column, bool $unique = false): void
    {
        $idxName = $this->generateIndexName($table, $column, $unique);
        parent::dropIndex($idxName, $table->value);
    }

    protected function generateIndexName(Tables $table, string|array $column, bool $unique): string
    {
        $pattern = $unique ? 'U_idx__%s_%s' : 'idx__%s_%s';
        if (is_array($column)) {
            array_walk($column, fn(&$value) => $value = mb_ucfirst($value));
            $column = implode('__', $column);
        } else {
            $column = mb_ucfirst($column);
        }

        return sprintf($pattern, $table->name, $column);
    }

    public function dropTableIfExists($table): void
    {
        parent::dropTable($table . ' IF EXISTS');
    }
}
