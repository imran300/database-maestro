<?php

namespace App\Services\Schema\Models;

class DatabaseSchema
{
    /** @var string */
    public $name;

    /** @var TableSchema[] */
    public $tables = [];

    public function __construct(string $name, array $tables = [])
    {
        $this->name = $name;
        $this->tables = $tables;
    }

    public function addTable(TableSchema $table): void
    {
        $this->tables[$table->name] = $table;
    }

    public function getTable(string $name): ?TableSchema
    {
        return $this->tables[$name] ?? null;
    }
}

