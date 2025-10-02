<?php

namespace App\Services\Schema\Models;

class ColumnSchema
{
    /** @var string */
    public $name;
    /** @var string|null */
    public $type;
    /** @var bool */
    public $nullable = false;
    /** @var mixed */
    public $default;
    /** @var bool */
    public $autoIncrement = false;
    /** @var bool */
    public $primary = false;
    /** @var int|null */
    public $length;
    /** @var int|null */
    public $precision;
    /** @var int|null */
    public $scale;

    public function __construct(
        string $name,
        ?string $type = null,
        bool $nullable = false,
        $default = null,
        bool $autoIncrement = false,
        bool $primary = false,
        ?int $length = null,
        ?int $precision = null,
        ?int $scale = null
    ) {
        $this->name = $name;
        $this->type = $type;
        $this->nullable = $nullable;
        $this->default = $default;
        $this->autoIncrement = $autoIncrement;
        $this->primary = $primary;
        $this->length = $length;
        $this->precision = $precision;
        $this->scale = $scale;
    }
}

