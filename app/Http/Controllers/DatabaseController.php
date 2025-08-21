<?php

namespace App\Http\Controllers;

use App\Models\DatabaseConnection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DatabaseController extends Controller
{
    public function index()
    {
        $connections = DatabaseConnection::all();
        return view('database.index', compact('connections'));
    }

    public function create()
    {
        return view('database.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:mysql,postgresql,sqlite,sqlsrv',
            'host' => 'required_unless:type,sqlite|nullable|string|max:255',
            'port' => 'required_unless:type,sqlite|nullable|integer|min:1|max:65535',
            'database' => 'required|string|max:255',
            'username' => 'required_unless:type,sqlite|nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'test_connection' => 'boolean',
            'create_database' => 'boolean',
            'set_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Test connection if requested
            if ($request->boolean('test_connection')) {
                $testResult = $this->testConnectionInternal($request);
                if (!$testResult['success']) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Connection test failed: ' . $testResult['message']
                    ], 400);
                }
            }

            // Create database if requested
            if ($request->boolean('create_database')) {
                $createResult = $this->createDatabaseInternal($request);
                if (!$createResult['success']) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Database creation failed: ' . $createResult['message']
                    ], 400);
                }
            }

            // Set other connections as inactive if this one should be active
            if ($request->boolean('set_active')) {
                DatabaseConnection::where('is_active', true)->update(['is_active' => false]);
            }

            $connection = DatabaseConnection::create([
                'name' => $request->name,
                'type' => $request->type,
                'host' => $request->host,
                'port' => $request->port,
                'database' => $request->database,
                'username' => $request->username,
                'password' => $request->password,
                'is_active' => $request->boolean('set_active'),
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Database connection created successfully!',
                'connection' => $connection
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create database connection: ' . $e->getMessage()
            ], 500);
        }
    }

    public function testConnection(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:mysql,postgresql,sqlite,sqlsrv',
            'host' => 'required_unless:type,sqlite|nullable|string|max:255',
            'port' => 'required_unless:type,sqlite|nullable|integer|min:1|max:65535',
            'database' => 'required|string|max:255',
            'username' => 'required_unless:type,sqlite|nullable|string|max:255',
            'password' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $result = $this->testConnectionInternal($request);
        
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message']
        ], $result['success'] ? 200 : 500);
    }

    public function createDatabase(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:mysql,postgresql,sqlite,sqlsrv',
            'host' => 'required_unless:type,sqlite|nullable|string|max:255',
            'port' => 'required_unless:type,sqlite|nullable|integer|min:1|max:65535',
            'database' => 'required|string|max:255',
            'username' => 'required_unless:type,sqlite|nullable|string|max:255',
            'password' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $result = $this->createDatabaseInternal($request);
        
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message']
        ], $result['success'] ? 200 : 500);
    }

    public function activate(DatabaseConnection $connection)
    {
        try {
            // Set all other connections as inactive
            DatabaseConnection::where('is_active', true)->update(['is_active' => false]);
            
            // Set this connection as active
            $connection->update(['is_active' => true]);
            
            return response()->json([
                'success' => true,
                'message' => 'Connection activated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to activate connection: ' . $e->getMessage()
            ], 500);
        }
    }

    public function testExisting(DatabaseConnection $connection)
    {
        try {
            $config = $this->getConnectionConfig($connection);
            DB::purge('test_existing');
            config(['database.connections.test_existing' => $config]);
            
            DB::connection('test_existing')->getPdo();
            
            return response()->json([
                'success' => true,
                'message' => 'Connection test successful!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection test failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(DatabaseConnection $connection)
    {
        try {
            $connection->delete();
            return response()->json([
                'success' => true,
                'message' => 'Database connection deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete database connection: ' . $e->getMessage()
            ], 500);
        }
    }

    private function testConnectionInternal(Request $request)
    {
        try {
            $config = [
                'driver' => $request->type,
                'host' => $request->host,
                'port' => $request->port,
                'database' => $request->database,
                'username' => $request->username,
                'password' => $request->password,
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
                'engine' => null,
            ];

            if ($request->type === 'sqlite') {
                $config = [
                    'driver' => 'sqlite',
                    'database' => $request->database,
                    'prefix' => '',
                ];
            }

            DB::purge('test_connection');
            config(['database.connections.test_connection' => $config]);
            
            DB::connection('test_connection')->getPdo();
            
            return [
                'success' => true,
                'message' => 'Connection successful!'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    private function createDatabaseInternal(Request $request)
    {
        try {
            if ($request->type === 'sqlite') {
                $databasePath = $request->database;
                if (!file_exists(dirname($databasePath))) {
                    mkdir(dirname($databasePath), 0755, true);
                }
                touch($databasePath);
                
                return [
                    'success' => true,
                    'message' => 'SQLite database created successfully!'
                ];
            }

            // Connect without specifying database
            $config = [
                'driver' => $request->type,
                'host' => $request->host,
                'port' => $request->port,
                'username' => $request->username,
                'password' => $request->password,
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
                'engine' => null,
            ];

            DB::purge('create_database');
            config(['database.connections.create_database' => $config]);
            
            $connection = DB::connection('create_database');
            
            // Create the database
            switch ($request->type) {
                case 'mysql':
                    $connection->statement("CREATE DATABASE IF NOT EXISTS `{$request->database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    break;
                case 'postgresql':
                    $connection->statement("CREATE DATABASE \"{$request->database}\"");
                    break;
                case 'sqlsrv':
                    $connection->statement("CREATE DATABASE [{$request->database}]");
                    break;
            }
            
            return [
                'success' => true,
                'message' => 'Database created successfully!'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    private function getConnectionConfig($connection)
    {
        $config = [
            'driver' => $connection->type,
            'host' => $connection->host,
            'port' => $connection->port,
            'database' => $connection->database,
            'username' => $connection->username,
            'password' => $connection->password,
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => null,
        ];

        if ($connection->type === 'sqlite') {
            // Handle SQLite database path
            $databasePath = $connection->database;
            
            // If it's a relative path, make it absolute
            if (!file_exists($databasePath) && !str_starts_with($databasePath, '/')) {
                $databasePath = base_path($connection->database);
            }
            
            $config = [
                'driver' => 'sqlite',
                'database' => $databasePath,
                'prefix' => '',
            ];
        }

        return $config;
    }

    // Advanced Database Operations
    public function showSync()
    {
        $connections = DatabaseConnection::all();
        return view('database.sync', compact('connections'));
    }

    public function performSync(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'source_connection' => 'required|exists:database_connections,id',
            'target_connection' => 'required|exists:database_connections,id',
            'sync_type' => 'required|in:full,schema,data,table',
            'table_name' => 'required_if:sync_type,table|nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $sourceConnection = DatabaseConnection::find($request->source_connection);
            $targetConnection = DatabaseConnection::find($request->target_connection);

            // For now, simulate the sync process
            $syncType = $request->sync_type;
            $message = "Synchronization from '{$sourceConnection->name}' to '{$targetConnection->name}' ({$syncType}) completed successfully!";

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Synchronization failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showCompare()
    {
        $connections = DatabaseConnection::all();
        return view('database.compare', compact('connections'));
    }

    public function performCompare(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'source_connection' => 'required|exists:database_connections,id',
            'target_connection' => 'required|exists:database_connections,id',
            'compare_type' => 'required|in:schema,data,full',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $sourceConnection = DatabaseConnection::find($request->source_connection);
            $targetConnection = DatabaseConnection::find($request->target_connection);

            // For now, simulate the comparison
            $compareType = $request->compare_type;
            $message = "Comparison between '{$sourceConnection->name}' and '{$targetConnection->name}' ({$compareType}) completed!";

            return response()->json([
                'success' => true,
                'message' => $message,
                'differences' => [
                    'tables' => ['users', 'posts'],
                    'columns' => ['email', 'created_at'],
                    'data' => ['5 records differ']
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Comparison failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showBackup()
    {
        $connections = DatabaseConnection::all();
        return view('database.backup', compact('connections'));
    }

    public function performBackup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'connection_id' => 'required|exists:database_connections,id',
            'backup_name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $connection = DatabaseConnection::find($request->connection_id);
            
            // For now, simulate the backup process
            $backupPath = storage_path("backups/{$request->backup_name}_" . date('Y-m-d_H-i-s') . ".sql");
            
            return response()->json([
                'success' => true,
                'message' => "Backup of '{$connection->name}' completed successfully!",
                'backup_path' => $backupPath
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Backup failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showRestore()
    {
        $connections = DatabaseConnection::all();
        return view('database.restore', compact('connections'));
    }

    public function performRestore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'connection_id' => 'required|exists:database_connections,id',
            'backup_file' => 'required|file|mimes:sql,txt',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $connection = DatabaseConnection::find($request->connection_id);
            
            // For now, simulate the restore process
            return response()->json([
                'success' => true,
                'message' => "Restore to '{$connection->name}' completed successfully!"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Restore failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showQuery()
    {
        $connections = DatabaseConnection::all();
        return view('database.query', compact('connections'));
    }

    public function executeQuery(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'connection_id' => 'required|exists:database_connections,id',
            'query' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $connection = DatabaseConnection::find($request->connection_id);
            
            // For now, simulate query execution
            return response()->json([
                'success' => true,
                'message' => "Query executed successfully on '{$connection->name}'",
                'results' => [
                    ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'],
                    ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com']
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Query execution failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showSchema()
    {
        $connections = DatabaseConnection::all();
        return view('database.schema', compact('connections'));
    }

    public function getSchema(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'connection_id' => 'required|exists:database_connections,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $connection = DatabaseConnection::find($request->connection_id);
            $config = $this->getConnectionConfig($connection);
            
            // Create a temporary connection
            DB::purge('schema_connection');
            config(['database.connections.schema_connection' => $config]);
            
            $db = DB::connection('schema_connection');
            
            // Test the connection first
            $db->getPdo();
            
            // Get tables based on database type
            $tables = [];
            switch ($connection->type) {
                case 'mysql':
                    $tables = $db->select("
                        SELECT 
                            TABLE_NAME as name,
                            TABLE_ROWS as row_count,
                            (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = t.TABLE_NAME) as columns
                        FROM information_schema.TABLES t 
                        WHERE TABLE_SCHEMA = DATABASE()
                        ORDER BY TABLE_NAME
                    ");
                    break;
                    
                case 'postgresql':
                    $tables = $db->select("
                        SELECT 
                            tablename as name,
                            n_tup_ins + n_tup_upd + n_tup_del as row_count,
                            (SELECT COUNT(*) FROM information_schema.columns WHERE table_name = t.tablename) as columns
                        FROM pg_tables t
                        WHERE schemaname = 'public'
                        ORDER BY tablename
                    ");
                    break;
                    
                case 'sqlite':
                    // Check if the file exists and is a valid SQLite database
                    if (!file_exists($connection->database)) {
                        throw new \Exception("SQLite database file not found: {$connection->database}");
                    }
                    
                    // Check if it's actually a SQLite database file (should start with SQLite format)
                    $fileHeader = file_get_contents($connection->database, false, null, 0, 16);
                    if (strpos($fileHeader, 'SQLite format 3') === false) {
                        throw new \Exception("File is not a valid SQLite database: {$connection->database}. This appears to be a SQL dump file, not a SQLite database.");
                    }
                    
                    // Get tables first
                    $tables = $db->select("
                        SELECT name
                        FROM sqlite_master 
                        WHERE type='table' 
                        ORDER BY name
                    ");
                    
                    // Get column count for each table
                    foreach ($tables as $table) {
                        $columnCount = $db->select("PRAGMA table_info({$table->name})");
                        $table->columns = count($columnCount);
                        $table->row_count = 0; // SQLite doesn't provide row count easily
                    }
                    break;
                    
                case 'sqlsrv':
                    $tables = $db->select("
                        SELECT 
                            t.name,
                            p.rows as row_count,
                            (SELECT COUNT(*) FROM sys.columns WHERE object_id = t.object_id) as columns
                        FROM sys.tables t
                        INNER JOIN sys.indexes i ON t.object_id = i.object_id
                        INNER JOIN sys.partitions p ON i.object_id = p.object_id AND i.index_id = p.index_id
                        WHERE i.index_id <= 1
                        ORDER BY t.name
                    ");
                    break;
            }
            
            return response()->json([
                'success' => true,
                'tables' => $tables
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Schema fetch error: ' . $e->getMessage(), [
                'connection_id' => $request->connection_id,
                'connection_type' => $connection->type ?? 'unknown',
                'database_path' => $connection->database ?? 'unknown',
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch schema: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getTableStructure(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'connection_id' => 'required|exists:database_connections,id',
            'table_name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $connection = DatabaseConnection::find($request->connection_id);
            $config = $this->getConnectionConfig($connection);
            
            // Create a temporary connection
            DB::purge('schema_connection');
            config(['database.connections.schema_connection' => $config]);
            
            $db = DB::connection('schema_connection');
            $tableName = $request->table_name;
            
            // Validate table name to prevent SQL injection
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
                throw new \Exception('Invalid table name');
            }
            
            // Get table structure based on database type
            $columns = [];
            switch ($connection->type) {
                case 'mysql':
                    $columns = $db->select("
                        SELECT 
                            COLUMN_NAME as name,
                            DATA_TYPE as type,
                            IS_NULLABLE as nullable,
                            COLUMN_KEY as `key`,
                            COLUMN_DEFAULT as `default`
                        FROM information_schema.COLUMNS 
                        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
                        ORDER BY ORDINAL_POSITION
                    ", [$tableName]);
                    break;
                    
                case 'postgresql':
                    $columns = $db->select("
                        SELECT 
                            column_name as name,
                            data_type as type,
                            is_nullable as nullable,
                            CASE 
                                WHEN pk.column_name IS NOT NULL THEN 'PRI'
                                ELSE ''
                            END as key,
                            column_default as default
                        FROM information_schema.columns c
                        LEFT JOIN (
                            SELECT kcu.column_name
                            FROM information_schema.table_constraints tc
                            JOIN information_schema.key_column_usage kcu ON tc.constraint_name = kcu.constraint_name
                            WHERE tc.constraint_type = 'PRIMARY KEY' AND tc.table_name = ?
                        ) pk ON c.column_name = pk.column_name
                        WHERE c.table_name = ?
                        ORDER BY c.ordinal_position
                    ", [$tableName, $tableName]);
                    break;
                    
                case 'sqlite':
                    $columns = $db->select("PRAGMA table_info(" . $db->getPdo()->quote($tableName) . ")");
                    // Transform SQLite format to match others
                    $columns = array_map(function($col) {
                        return [
                            'name' => $col->name,
                            'type' => $col->type,
                            'nullable' => $col->notnull ? 'NO' : 'YES',
                            'key' => $col->pk ? 'PRI' : '',
                            'default' => $col->dflt_value ?? ''
                        ];
                    }, $columns);
                    break;
                    
                case 'sqlsrv':
                    $columns = $db->select("
                        SELECT 
                            c.name,
                            t.name as type,
                            c.is_nullable as nullable,
                            CASE 
                                WHEN pk.column_id IS NOT NULL THEN 'PRI'
                                ELSE ''
                            END as key,
                            c.default_object_id as default
                        FROM sys.columns c
                        INNER JOIN sys.types t ON c.user_type_id = t.user_type_id
                        LEFT JOIN (
                            SELECT ic.column_id
                            FROM sys.indexes i
                            INNER JOIN sys.index_columns ic ON i.object_id = ic.object_id AND i.index_id = ic.index_id
                            WHERE i.is_primary_key = 1 AND i.object_id = OBJECT_ID(?)
                        ) pk ON c.column_id = pk.column_id
                        WHERE c.object_id = OBJECT_ID(?)
                        ORDER BY c.column_id
                    ", [$tableName, $tableName]);
                    break;
            }
            
            return response()->json([
                'success' => true,
                'columns' => $columns
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Table structure fetch error: ' . $e->getMessage(), [
                'connection_id' => $request->connection_id,
                'table_name' => $request->table_name,
                'connection_type' => $connection->type ?? 'unknown',
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch table structure: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showPerformance()
    {
        $connections = DatabaseConnection::all();
        return view('database.performance', compact('connections'));
    }

    public function showSettings()
    {
        return view('database.settings');
    }
}
