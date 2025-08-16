<?php

namespace App\Console\Commands;

use App\Models\DatabaseConnection;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DatabaseMaestroCommand extends Command
{
    protected $signature = 'db:maestro {action?}';
    
    protected $description = 'Database Maestro - Connect to existing databases or create new ones';

    public function handle()
    {
        $action = $this->argument('action') ?: 'menu';
        
        switch ($action) {
            case 'list':
                $this->listConnections();
                break;
            case 'create':
                $this->createConnection();
                break;
            case 'test':
                $this->testConnection();
                break;
            case 'delete':
                $this->deleteConnection();
                break;
            case 'menu':
            default:
                $this->showMenu();
                break;
        }
    }

    private function showMenu()
    {
        $this->info('=== Database Maestro ===');
        $this->line('');
        
        $options = [
            '1' => 'List all connections',
            '2' => 'Create new connection',
            '3' => 'Test connection',
            '4' => 'Delete connection',
            '5' => 'Exit'
        ];

        foreach ($options as $key => $option) {
            $this->line("{$key}. {$option}");
        }

        $choice = $this->ask('Choose an option (1-5)');

        switch ($choice) {
            case '1':
                $this->listConnections();
                break;
            case '2':
                $this->createConnection();
                break;
            case '3':
                $this->testConnection();
                break;
            case '4':
                $this->deleteConnection();
                break;
            case '5':
                $this->info('Goodbye!');
                return;
            default:
                $this->error('Invalid option. Please try again.');
                $this->showMenu();
        }
    }

    private function listConnections()
    {
        $connections = DatabaseConnection::all();
        
        if ($connections->isEmpty()) {
            $this->info('No database connections found.');
            $this->line('');
            return;
        }

        $this->info('Database Connections:');
        $this->line('');

        $headers = ['ID', 'Name', 'Type', 'Host', 'Database', 'Status'];
        $rows = [];

        foreach ($connections as $connection) {
            $rows[] = [
                $connection->id,
                $connection->name,
                strtoupper($connection->type),
                $connection->type === 'sqlite' ? 'File-based' : $connection->host . ':' . $connection->port,
                $connection->database,
                $connection->is_active ? 'Active' : 'Inactive'
            ];
        }

        $this->table($headers, $rows);
        $this->line('');
    }

    private function createConnection()
    {
        $this->info('=== Create New Database Connection ===');
        $this->line('');

        // Get connection details
        $name = $this->ask('Connection name');
        
        $type = $this->choice('Database type', [
            'mysql' => 'MySQL',
            'postgresql' => 'PostgreSQL', 
            'sqlite' => 'SQLite',
            'sqlsrv' => 'SQL Server'
        ]);

        $database = $this->ask('Database name');

        $host = null;
        $port = null;
        $username = null;
        $password = null;

        if ($type !== 'sqlite') {
            $host = $this->ask('Host', 'localhost');
            $port = $this->ask('Port', $this->getDefaultPort($type));
            $username = $this->ask('Username');
            $password = $this->secret('Password');
        } else {
            // For SQLite, ask for the database file path
            $database = $this->ask('Database file path (e.g., /path/to/database.sqlite)', $database);
            // Convert to absolute path if it's not already
            if (!file_exists($database) && !pathinfo($database, PATHINFO_DIRNAME)) {
                $database = database_path($database);
            }
        }

        // Validate input
        $validator = Validator::make([
            'name' => $name,
            'type' => $type,
            'host' => $host,
            'port' => $port,
            'database' => $database,
            'username' => $username,
            'password' => $password,
        ], [
            'name' => 'required|string|max:255',
            'type' => 'required|in:mysql,postgresql,sqlite,sqlsrv',
            'host' => 'required_unless:type,sqlite|nullable|string|max:255',
            'port' => 'required_unless:type,sqlite|nullable|integer|min:1|max:65535',
            'database' => 'required|string|max:255',
            'username' => 'required_unless:type,sqlite|nullable|string|max:255',
            'password' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            $this->error('Validation failed:');
            foreach ($validator->errors()->all() as $error) {
                $this->error("- {$error}");
            }
            return;
        }

        // Ask if user wants to test connection first
        if ($this->confirm('Would you like to test the connection before saving?')) {
            $testResult = $this->testConnectionWithData($type, $host, $port, $database, $username, $password);
            if (!$testResult) {
                if (!$this->confirm('Connection failed. Do you want to save anyway?')) {
                    return;
                }
            }
        }

        // Ask if user wants to create database if it doesn't exist
        if ($this->confirm('Would you like to create the database if it doesn\'t exist?')) {
            $this->createDatabaseIfNotExists($type, $host, $port, $database, $username, $password);
        }

        // Save connection
        try {
            $connection = DatabaseConnection::create([
                'name' => $name,
                'type' => $type,
                'host' => $host,
                'port' => $port,
                'database' => $database,
                'username' => $username,
                'password' => $password,
                'is_active' => false,
            ]);

            $this->info("Connection '{$name}' created successfully!");
            
            if ($this->confirm('Would you like to set this as the active connection?')) {
                $connection->update(['is_active' => true]);
                $this->info("Connection '{$name}' is now active!");
            }
        } catch (\Exception $e) {
            $this->error("Failed to create connection: {$e->getMessage()}");
        }

        $this->line('');
    }

    private function testConnection()
    {
        $connections = DatabaseConnection::all();
        
        if ($connections->isEmpty()) {
            $this->info('No connections to test.');
            return;
        }

        // Create a choice array with name as key and display text as value
        $connectionChoices = [];
        foreach ($connections as $connection) {
            $displayText = "{$connection->name} ({$connection->type})";
            $connectionChoices[$connection->name] = $displayText;
        }
        
        $selectedName = $this->choice('Select connection to test', $connectionChoices);
        
        $connection = DatabaseConnection::where('name', $selectedName)->first();
        
        if (!$connection) {
            $this->error('Connection not found.');
            return;
        }

        $this->info("Testing connection: {$connection->name}");
        
        $result = $this->testConnectionWithData(
            $connection->type,
            $connection->host,
            $connection->port,
            $connection->database,
            $connection->username,
            $connection->password
        );

        if ($result) {
            $this->info('Connection test successful!');
        } else {
            $this->error('Connection test failed!');
        }
    }

    private function deleteConnection()
    {
        $connections = DatabaseConnection::all();
        
        if ($connections->isEmpty()) {
            $this->info('No connections to delete.');
            return;
        }

        // Create a choice array with name as key and display text as value
        $connectionChoices = [];
        foreach ($connections as $connection) {
            $displayText = "{$connection->name} ({$connection->type})";
            $connectionChoices[$connection->name] = $displayText;
        }
        
        $selectedName = $this->choice('Select connection to delete', $connectionChoices);
        
        $connection = DatabaseConnection::where('name', $selectedName)->first();
        
        if (!$connection) {
            $this->error('Connection not found.');
            return;
        }

        if ($this->confirm("Are you sure you want to delete '{$connection->name}'?")) {
            try {
                $connection->delete();
                $this->info("Connection '{$connection->name}' deleted successfully!");
            } catch (\Exception $e) {
                $this->error("Failed to delete connection: {$e->getMessage()}");
            }
        }
    }

    private function testConnectionWithData($type, $host, $port, $database, $username, $password)
    {
        try {
            $config = [
                'driver' => $type,
                'host' => $host,
                'port' => $port,
                'database' => $database,
                'username' => $username,
                'password' => $password,
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
                'engine' => null,
            ];

            if ($type === 'sqlite') {
                $config = [
                    'driver' => 'sqlite',
                    'database' => $database,
                    'prefix' => '',
                ];
            }

            DB::purge('test_connection');
            config(['database.connections.test_connection' => $config]);
            
            DB::connection('test_connection')->getPdo();
            
            return true;
        } catch (\Exception $e) {
            $this->error("Connection failed: {$e->getMessage()}");
            return false;
        }
    }

    private function createDatabaseIfNotExists($type, $host, $port, $database, $username, $password)
    {
        try {
            if ($type === 'sqlite') {
                $databasePath = $database;
                if (!file_exists(dirname($databasePath))) {
                    mkdir(dirname($databasePath), 0755, true);
                }
                touch($databasePath);
                $this->info('SQLite database created successfully!');
                return;
            }

            // Connect without specifying database
            $config = [
                'driver' => $type,
                'host' => $host,
                'port' => $port,
                'username' => $username,
                'password' => $password,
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
            switch ($type) {
                case 'mysql':
                    $connection->statement("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    break;
                case 'postgresql':
                    $connection->statement("CREATE DATABASE \"{$database}\"");
                    break;
                case 'sqlsrv':
                    $connection->statement("CREATE DATABASE [{$database}]");
                    break;
            }
            
            $this->info("Database '{$database}' created successfully!");
        } catch (\Exception $e) {
            $this->error("Failed to create database: {$e->getMessage()}");
        }
    }

    private function getDefaultPort($type)
    {
        $defaults = [
            'mysql' => 3306,
            'postgresql' => 5432,
            'sqlsrv' => 1433
        ];
        
        return $defaults[$type] ?? 3306;
    }
}
