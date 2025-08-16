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
            'host' => 'required_unless:type,sqlite|string|max:255',
            'port' => 'required_unless:type,sqlite|integer|min:1|max:65535',
            'database' => 'required|string|max:255',
            'username' => 'required_unless:type,sqlite|string|max:255',
            'password' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $connection = DatabaseConnection::create($request->all());
            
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
            'host' => 'required_unless:type,sqlite|string|max:255',
            'port' => 'required_unless:type,sqlite|integer|min:1|max:65535',
            'database' => 'required|string|max:255',
            'username' => 'required_unless:type,sqlite|string|max:255',
            'password' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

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
            
            return response()->json([
                'success' => true,
                'message' => 'Connection successful!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function createDatabase(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:mysql,postgresql,sqlite,sqlsrv',
            'host' => 'required_unless:type,sqlite|string|max:255',
            'port' => 'required_unless:type,sqlite|integer|min:1|max:65535',
            'database' => 'required|string|max:255',
            'username' => 'required_unless:type,sqlite|string|max:255',
            'password' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // First, connect without specifying database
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

            if ($request->type === 'sqlite') {
                // For SQLite, just create the file
                $databasePath = $request->database;
                if (!file_exists(dirname($databasePath))) {
                    mkdir(dirname($databasePath), 0755, true);
                }
                touch($databasePath);
                
                return response()->json([
                    'success' => true,
                    'message' => 'SQLite database created successfully!'
                ]);
            }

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
            
            return response()->json([
                'success' => true,
                'message' => 'Database created successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create database: ' . $e->getMessage()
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
}
