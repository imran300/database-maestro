<?php

namespace App\Services\Schema\Models;

class TableSchema
{
    /** @var string */
    public $name;

    /** @var ColumnSchema[] */
    public $columns = [];

    /** @var IndexSchema[] */
    public $indexes = [];

    /** @var ForeignKeySchema[] */
    public $foreignKeys = [];

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function addColumn(ColumnSchema $column): void
    {
        $this->columns[$column->name] = $column;
    }

    public function addIndex(IndexSchema $index): void
    {
        $this->indexes[$index->name] = $index;
    }

    public function addForeignKey(ForeignKeySchema $fk): void
    {
        $this->foreignKeys[$fk->name] = $fk;
    }
}

