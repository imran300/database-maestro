@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Database Schema Viewer</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        View and explore database schemas
                    </p>
                </div>
                <a href="{{ route('database.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Connections
                </a>
            </div>
        </div>

        <div class="p-6">
            <!-- Connection Selection -->
            <div class="mb-6">
                <label for="connection_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Select Database Connection
                </label>
                <div class="mt-1">
                    <select name="connection_id" 
                            id="connection_id" 
                            onchange="loadSchema()"
                            class="shadow-sm block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600">
                        <option value="">Select database connection</option>
                        @foreach($connections as $connection)
                            <option value="{{ $connection->id }}">
                                {{ $connection->name }} ({{ strtoupper($connection->type) }} - {{ $connection->database }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Schema Content -->
            <div id="schemaContent" class="hidden">
                <!-- Tables Section -->
                <div class="mb-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Tables</h3>
                    <div id="tablesList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Tables will be populated here -->
                    </div>
                </div>

                <!-- Table Details -->
                <div id="tableDetails" class="hidden">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Table Structure</h3>
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                        <div id="tableStructure">
                            <!-- Table structure will be populated here -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="text-center text-gray-500 dark:text-gray-400 py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                </svg>
                <p class="mt-2 text-sm">Select a database connection to view its schema</p>
            </div>
        </div>
    </div>
</div>

<script>
function loadSchema() {
    const connectionId = document.getElementById('connection_id').value;
    
    if (!connectionId) {
        document.getElementById('schemaContent').classList.add('hidden');
        document.getElementById('emptyState').classList.remove('hidden');
        return;
    }
    
    // Show loading state
    document.getElementById('schemaContent').classList.add('hidden');
    document.getElementById('emptyState').classList.add('hidden');
    
    // Fetch real schema data
    fetch('{{ route("database.schema.get") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            connection_id: connectionId
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSchemaData(data.tables);
        } else {
            showError(data.message);
        }
    })
    .catch(error => {
        showError('Failed to load schema data');
    });
}

function showSchemaData(tables) {
    const tablesList = document.getElementById('tablesList');
    let html = '';
    
    if (tables.length === 0) {
        html = `
            <div class="col-span-full text-center text-gray-500 dark:text-gray-400 py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                </svg>
                <p class="mt-2 text-sm">No tables found in this database</p>
            </div>
        `;
    } else {
        tables.forEach(table => {
            html += `
                <div class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-4 cursor-pointer hover:shadow-md transition-shadow" onclick="showTableDetails('${table.name}')">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white">${table.name}</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400">${table.columns} columns, ${table.row_count || 0} rows</p>
                        </div>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </div>
            `;
        });
    }
    
    tablesList.innerHTML = html;
    document.getElementById('schemaContent').classList.remove('hidden');
    document.getElementById('emptyState').classList.add('hidden');
}

function showTableDetails(tableName) {
    const connectionId = document.getElementById('connection_id').value;
    
    // Fetch real table structure
    fetch('{{ route("database.schema.table") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            connection_id: connectionId,
            table_name: tableName
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayTableStructure(tableName, data.columns);
        } else {
            showError(data.message);
        }
    })
    .catch(error => {
        showError('Failed to load table structure');
    });
}

function displayTableStructure(tableName, columns) {
    const structureDiv = document.getElementById('tableStructure');
    
    let html = `
        <div class="mb-4">
            <h4 class="text-md font-medium text-gray-900 dark:text-white">${tableName}</h4>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                <thead class="bg-gray-50 dark:bg-gray-600">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Column</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Type</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nullable</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Key</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Default</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-700 divide-y divide-gray-200 dark:divide-gray-600">
    `;
    
    columns.forEach(column => {
        html += `
            <tr>
                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300 font-medium">${column.name}</td>
                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">${column.type}</td>
                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">${column.nullable}</td>
                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">${column.key}</td>
                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">${column.default || ''}</td>
            </tr>
        `;
    });
    
    html += `
                </tbody>
            </table>
        </div>
    `;
    
    structureDiv.innerHTML = html;
    document.getElementById('tableDetails').classList.remove('hidden');
}

function showError(message) {
    const tablesList = document.getElementById('tablesList');
    tablesList.innerHTML = `
        <div class="col-span-full text-center text-red-500 dark:text-red-400 py-8">
            <svg class="mx-auto h-12 w-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
            <p class="mt-2 text-sm">${message}</p>
        </div>
    `;
    document.getElementById('schemaContent').classList.remove('hidden');
    document.getElementById('emptyState').classList.add('hidden');
}
</script>
@endsection
