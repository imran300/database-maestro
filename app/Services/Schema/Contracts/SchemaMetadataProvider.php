<?php

namespace App\Services\Schema\Contracts;

interface SchemaMetadataProvider
{
    /**
     * @return array<int, object> rows with property TABLE_NAME
     */
    public function getTables(): array;

    /**
     * @return array<int, object> rows with properties: TABLE_NAME, COLUMN_NAME, ORDINAL_POSITION,
     *         COLUMN_TYPE, DATA_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, COLUMN_KEY,
     *         CHARACTER_MAXIMUM_LENGTH, NUMERIC_PRECISION, NUMERIC_SCALE
     */
    public function getColumns(): array;

    /**
     * @return array<int, object> rows with properties: TABLE_NAME, INDEX_NAME, NON_UNIQUE,
     *         SEQ_IN_INDEX, COLUMN_NAME, INDEX_TYPE
     */
    public function getIndexes(): array;

    /**
     * @return array<int, object> rows with properties: CONSTRAINT_NAME, TABLE_NAME,
     *         COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME,
     *         UPDATE_RULE, DELETE_RULE, ORDINAL_POSITION
     */
    public function getForeignKeys(): array;
}

