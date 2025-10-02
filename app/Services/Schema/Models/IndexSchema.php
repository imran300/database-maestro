<?php

namespace App\Services\Schema\Models;

class IndexSchema
{
    /** @var string */
    public $name;
    /** @var string[] */
    public $columns = [];
    /** @var bool */
    public $unique = false;
    /** @var string|null */
    public $type; // BTREE, HASH, FULLTEXT, SPATIAL, etc.

    public function __construct(string $name, array $columns = [], bool $unique = false, ?string $type = null)
    {
        $this->name = $name;
        $this->columns = $columns;
        $this->unique = $unique;
        $this->type = $type;
    }
}

