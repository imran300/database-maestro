<?php

namespace App\Services\Schema\Models;

class ForeignKeySchema
{
    /** @var string */
    public $name;
    /** @var string[] */
    public $columns = [];
    /** @var string */
    public $referencedTable;
    /** @var string[] */
    public $referencedColumns = [];
    /** @var string|null */
    public $onUpdate;
    /** @var string|null */
    public $onDelete;

    public function __construct(
        string $name,
        array $columns,
        string $referencedTable,
        array $referencedColumns,
        ?string $onUpdate = null,
        ?string $onDelete = null
    ) {
        $this->name = $name;
        $this->columns = $columns;
        $this->referencedTable = $referencedTable;
        $this->referencedColumns = $referencedColumns;
        $this->onUpdate = $onUpdate;
        $this->onDelete = $onDelete;
    }
}

