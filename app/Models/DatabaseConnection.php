<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatabaseConnection extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'host',
        'port',
        'database',
        'username',
        'password',
        'is_active',
        'connection_string',
        'options'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'options' => 'array'
    ];

    protected $hidden = [
        'password'
    ];

    public function getConnectionStringAttribute($value)
    {
        if ($value) {
            return $value;
        }

        // Generate connection string based on type
        switch ($this->type) {
            case 'mysql':
                return "mysql://{$this->username}:{$this->password}@{$this->host}:{$this->port}/{$this->database}";
            case 'postgresql':
                return "pgsql://{$this->username}:{$this->password}@{$this->host}:{$this->port}/{$this->database}";
            case 'sqlite':
                return "sqlite://{$this->database}";
            case 'sqlsrv':
                return "sqlsrv://{$this->host}:{$this->port}/{$this->database}";
            default:
                return null;
        }
    }

    public function testConnection()
    {
        try {
            $config = [
                'driver' => $this->type,
                'host' => $this->host,
                'port' => $this->port,
                'database' => $this->database,
                'username' => $this->username,
                'password' => $this->password,
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
                'engine' => null,
            ];

            if ($this->type === 'sqlite') {
                $config = [
                    'driver' => 'sqlite',
                    'database' => $this->database,
                    'prefix' => '',
                ];
            }

            \DB::purge('test_connection');
            \Config::set('database.connections.test_connection', $config);
            
            \DB::connection('test_connection')->getPdo();
            
            return [
                'success' => true,
                'message' => 'Connection successful!'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Connection failed: ' . $e->getMessage()
            ];
        }
    }
}
