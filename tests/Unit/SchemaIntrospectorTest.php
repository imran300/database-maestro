<?php

namespace Tests\Unit;

use App\Services\Schema\Contracts\SchemaMetadataProvider;
use App\Services\Schema\SchemaIntrospector;
use PHPUnit\Framework\TestCase;

class SchemaIntrospectorTest extends TestCase
{
    public function test_builds_schema_model_from_provider(): void
    {
        $provider = new class implements SchemaMetadataProvider {
            public function getTables(): array
            {
                return [
                    (object)['TABLE_NAME' => 'users'],
                    (object)['TABLE_NAME' => 'posts'],
                ];
            }
            public function getColumns(): array
            {
                return [
                    (object)[
                        'TABLE_NAME' => 'users', 'COLUMN_NAME' => 'id', 'ORDINAL_POSITION' => 1,
                        'COLUMN_TYPE' => 'bigint', 'DATA_TYPE' => 'bigint', 'IS_NULLABLE' => 'NO',
                        'COLUMN_DEFAULT' => null, 'EXTRA' => 'auto_increment', 'COLUMN_KEY' => 'PRI',
                        'CHARACTER_MAXIMUM_LENGTH' => null, 'NUMERIC_PRECISION' => 20, 'NUMERIC_SCALE' => 0,
                    ],
                    (object)[
                        'TABLE_NAME' => 'users', 'COLUMN_NAME' => 'email', 'ORDINAL_POSITION' => 2,
                        'COLUMN_TYPE' => 'varchar(255)', 'DATA_TYPE' => 'varchar', 'IS_NULLABLE' => 'NO',
                        'COLUMN_DEFAULT' => null, 'EXTRA' => '', 'COLUMN_KEY' => 'UNI',
                        'CHARACTER_MAXIMUM_LENGTH' => 255, 'NUMERIC_PRECISION' => null, 'NUMERIC_SCALE' => null,
                    ],
                    (object)[
                        'TABLE_NAME' => 'posts', 'COLUMN_NAME' => 'id', 'ORDINAL_POSITION' => 1,
                        'COLUMN_TYPE' => 'bigint', 'DATA_TYPE' => 'bigint', 'IS_NULLABLE' => 'NO',
                        'COLUMN_DEFAULT' => null, 'EXTRA' => 'auto_increment', 'COLUMN_KEY' => 'PRI',
                        'CHARACTER_MAXIMUM_LENGTH' => null, 'NUMERIC_PRECISION' => 20, 'NUMERIC_SCALE' => 0,
                    ],
                    (object)[
                        'TABLE_NAME' => 'posts', 'COLUMN_NAME' => 'user_id', 'ORDINAL_POSITION' => 2,
                        'COLUMN_TYPE' => 'bigint', 'DATA_TYPE' => 'bigint', 'IS_NULLABLE' => 'NO',
                        'COLUMN_DEFAULT' => null, 'EXTRA' => '', 'COLUMN_KEY' => 'MUL',
                        'CHARACTER_MAXIMUM_LENGTH' => null, 'NUMERIC_PRECISION' => 20, 'NUMERIC_SCALE' => 0,
                    ],
                ];
            }
            public function getIndexes(): array
            {
                return [
                    // users PRIMARY(id)
                    (object)['TABLE_NAME' => 'users', 'INDEX_NAME' => 'PRIMARY', 'NON_UNIQUE' => 0, 'SEQ_IN_INDEX' => 1, 'COLUMN_NAME' => 'id', 'INDEX_TYPE' => 'BTREE'],
                    // users email unique (simulated)
                    (object)['TABLE_NAME' => 'users', 'INDEX_NAME' => 'users_email_unique', 'NON_UNIQUE' => 0, 'SEQ_IN_INDEX' => 1, 'COLUMN_NAME' => 'email', 'INDEX_TYPE' => 'BTREE'],
                    // posts PRIMARY(id)
                    (object)['TABLE_NAME' => 'posts', 'INDEX_NAME' => 'PRIMARY', 'NON_UNIQUE' => 0, 'SEQ_IN_INDEX' => 1, 'COLUMN_NAME' => 'id', 'INDEX_TYPE' => 'BTREE'],
                    // posts user_id index
                    (object)['TABLE_NAME' => 'posts', 'INDEX_NAME' => 'posts_user_id_index', 'NON_UNIQUE' => 1, 'SEQ_IN_INDEX' => 1, 'COLUMN_NAME' => 'user_id', 'INDEX_TYPE' => 'BTREE'],
                ];
            }
            public function getForeignKeys(): array
            {
                return [
                    // posts user_id -> users id
                    (object)[
                        'CONSTRAINT_NAME' => 'posts_user_id_foreign',
                        'TABLE_NAME' => 'posts',
                        'COLUMN_NAME' => 'user_id',
                        'REFERENCED_TABLE_NAME' => 'users',
                        'REFERENCED_COLUMN_NAME' => 'id',
                        'UPDATE_RULE' => 'RESTRICT',
                        'DELETE_RULE' => 'CASCADE',
                        'ORDINAL_POSITION' => 1,
                    ],
                ];
            }
        };

        $introspector = new SchemaIntrospector();
        $schema = $introspector->inspect('example', $provider);

        $this->assertEquals('example', $schema->name);
        $this->assertArrayHasKey('users', $schema->tables);
        $this->assertArrayHasKey('posts', $schema->tables);

        // users table
        $users = $schema->tables['users'];
        $this->assertArrayHasKey('id', $users->columns);
        $this->assertTrue($users->columns['id']->primary);
        $this->assertTrue($users->columns['id']->autoIncrement);
        $this->assertArrayHasKey('users_email_unique', $users->indexes);

        // posts table
        $posts = $schema->tables['posts'];
        $this->assertArrayHasKey('PRIMARY', $posts->indexes);
        $this->assertArrayHasKey('posts_user_id_index', $posts->indexes);
        $this->assertArrayHasKey('posts_user_id_foreign', $posts->foreignKeys);
        $this->assertEquals(['user_id'], $posts->foreignKeys['posts_user_id_foreign']->columns);
        $this->assertEquals('users', $posts->foreignKeys['posts_user_id_foreign']->referencedTable);
    }
}

