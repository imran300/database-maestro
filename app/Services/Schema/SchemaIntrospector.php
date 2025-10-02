<?php

namespace App\Services\Schema;

use App\Services\Schema\Contracts\SchemaMetadataProvider;
use App\Services\Schema\Models\ColumnSchema;
use App\Services\Schema\Models\DatabaseSchema;
use App\Services\Schema\Models\ForeignKeySchema;
use App\Services\Schema\Models\IndexSchema;
use App\Services\Schema\Models\TableSchema;

class SchemaIntrospector
{
    /**
     * Build a DatabaseSchema from a metadata provider.
     */
    public function inspect(string $databaseName, SchemaMetadataProvider $provider): DatabaseSchema
    {
        $db = new DatabaseSchema($databaseName);

        // Build tables first
        $tables = [];
        foreach ($provider->getTables() as $row) {
            $table = new TableSchema($row->TABLE_NAME);
            $tables[$table->name] = $table;
            $db->addTable($table);
        }

        // Attach columns
        foreach ($provider->getColumns() as $row) {
            if (!isset($tables[$row->TABLE_NAME])) {
                $tables[$row->TABLE_NAME] = new TableSchema($row->TABLE_NAME);
                $db->addTable($tables[$row->TABLE_NAME]);
            }
            $col = new ColumnSchema(
                $row->COLUMN_NAME,
                $row->DATA_TYPE,
                strtoupper($row->IS_NULLABLE ?? 'NO') === 'YES',
                $row->COLUMN_DEFAULT ?? null,
                isset($row->EXTRA) && stripos((string) $row->EXTRA, 'auto_increment') !== false,
                isset($row->COLUMN_KEY) && strtoupper((string) $row->COLUMN_KEY) === 'PRI',
                isset($row->CHARACTER_MAXIMUM_LENGTH) ? ($row->CHARACTER_MAXIMUM_LENGTH !== null ? (int) $row->CHARACTER_MAXIMUM_LENGTH : null) : null,
                isset($row->NUMERIC_PRECISION) ? ($row->NUMERIC_PRECISION !== null ? (int) $row->NUMERIC_PRECISION : null) : null,
                isset($row->NUMERIC_SCALE) ? ($row->NUMERIC_SCALE !== null ? (int) $row->NUMERIC_SCALE : null) : null
            );
            $tables[$row->TABLE_NAME]->addColumn($col);
        }

        // Attach indexes (group by index name)
        $indexGroups = [];
        foreach ($provider->getIndexes() as $row) {
            $t = $row->TABLE_NAME;
            $i = $row->INDEX_NAME;
            if (!isset($indexGroups[$t])) $indexGroups[$t] = [];
            if (!isset($indexGroups[$t][$i])) $indexGroups[$t][$i] = [
                'name' => $i,
                'columns' => [],
                'unique' => isset($row->NON_UNIQUE) ? ((int) $row->NON_UNIQUE === 0) : false,
                'type' => $row->INDEX_TYPE ?? null,
            ];
            $indexGroups[$t][$i]['columns'][(int)($row->SEQ_IN_INDEX ?? 0)] = $row->COLUMN_NAME;
        }
        foreach ($indexGroups as $tableName => $indexes) {
            if (!isset($tables[$tableName])) {
                $tables[$tableName] = new TableSchema($tableName);
                $db->addTable($tables[$tableName]);
            }
            foreach ($indexes as $idx) {
                ksort($idx['columns']);
                $tables[$tableName]->addIndex(new IndexSchema($idx['name'], array_values($idx['columns']), $idx['unique'], $idx['type']));
            }
        }

        // Attach foreign keys (group by constraint)
        $fkGroups = [];
        foreach ($provider->getForeignKeys() as $row) {
            $t = $row->TABLE_NAME;
            $c = $row->CONSTRAINT_NAME;
            if (!isset($fkGroups[$t])) $fkGroups[$t] = [];
            if (!isset($fkGroups[$t][$c])) $fkGroups[$t][$c] = [
                'name' => $c,
                'columns' => [],
                'refTable' => $row->REFERENCED_TABLE_NAME,
                'refColumns' => [],
                'onUpdate' => $row->UPDATE_RULE ?? null,
                'onDelete' => $row->DELETE_RULE ?? null,
            ];
            $position = (int)($row->ORDINAL_POSITION ?? 0);
            $fkGroups[$t][$c]['columns'][$position] = $row->COLUMN_NAME;
            $fkGroups[$t][$c]['refColumns'][$position] = $row->REFERENCED_COLUMN_NAME;
        }
        foreach ($fkGroups as $tableName => $fks) {
            if (!isset($tables[$tableName])) {
                $tables[$tableName] = new TableSchema($tableName);
                $db->addTable($tables[$tableName]);
            }
            foreach ($fks as $fk) {
                ksort($fk['columns']);
                ksort($fk['refColumns']);
                $tables[$tableName]->addForeignKey(
                    new ForeignKeySchema(
                        $fk['name'],
                        array_values($fk['columns']),
                        $fk['refTable'],
                        array_values($fk['refColumns']),
                        $fk['onUpdate'],
                        $fk['onDelete']
                    )
                );
            }
        }

        return $db;
    }
}

