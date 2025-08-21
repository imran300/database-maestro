@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Create New Database Connection</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Add a new database connection to your Database Maestro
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

        <form id="connectionForm" class="p-6 space-y-6">
            @csrf
            
            <!-- Connection Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Connection Name <span class="text-red-500">*</span>
                </label>
                <div class="mt-1">
                    <input type="text" 
                           name="name" 
                           id="name" 
                           required
                           class="shadow-sm block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600"
                           placeholder="e.g., Production MySQL, Local PostgreSQL">
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    A descriptive name for this database connection
                </p>
            </div>

            <!-- Database Type -->
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Database Type <span class="text-red-500">*</span>
                </label>
                <div class="mt-1">
                    <select name="type" 
                            id="type" 
                            required
                            onchange="toggleDatabaseFields()"
                            class="shadow-sm block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600">
                        <option value="">Select database type</option>
                        <option value="mysql">MySQL</option>
                        <option value="postgresql">PostgreSQL</option>
                        <option value="sqlite">SQLite</option>
                        <option value="sqlsrv">SQL Server</option>
                    </select>
                </div>
            </div>

            <!-- Database Name -->
            <div>
                <label for="database" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Database Name <span class="text-red-500">*</span>
                </label>
                <div class="mt-1">
                    <input type="text" 
                           name="database" 
                           id="database" 
                           required
                           class="shadow-sm block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600"
                           placeholder="database_name">
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    The name of the database to connect to
                </p>
            </div>

            <!-- Server Fields (hidden for SQLite) -->
            <div id="serverFields" class="space-y-6 hidden">
                <!-- Host -->
                <div>
                    <label for="host" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Host <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1">
                        <input type="text" 
                               name="host" 
                               id="host" 
                               class="shadow-sm focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md"
                               placeholder="localhost">
                    </div>
                </div>

                <!-- Port -->
                <div>
                    <label for="port" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Port <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1">
                        <input type="number" 
                               name="port" 
                               id="port" 
                               class="shadow-sm focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md"
                               placeholder="3306">
                    </div>
                </div>

                <!-- Username -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Username <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1">
                        <input type="text" 
                               name="username" 
                               id="username" 
                               class="shadow-sm focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md"
                               placeholder="root">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Password
                    </label>
                    <div class="mt-1 relative">
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="shadow-sm focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md pr-10"
                               placeholder="Enter password">
                        <button type="button" 
                                onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="eyeIcon" class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- SQLite File Path (hidden for server databases) -->
            <div id="sqliteFields" class="space-y-6 hidden">
                <div>
                    <label for="sqlite_path" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Database File Path <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1">
                        <input type="text" 
                               name="sqlite_path" 
                               id="sqlite_path" 
                               class="shadow-sm focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md"
                               placeholder="/path/to/database.sqlite">
                    </div>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Full path to the SQLite database file
                    </p>
                </div>
            </div>

            <!-- Options -->
            <div class="space-y-4">
                <div class="flex items-center">
                    <input type="checkbox" 
                           name="test_connection" 
                           id="test_connection" 
                           class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                    <label for="test_connection" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                        Test connection before saving
                    </label>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" 
                           name="create_database" 
                           id="create_database" 
                           class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                    <label for="create_database" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                        Create database if it doesn't exist
                    </label>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" 
                           name="set_active" 
                           id="set_active" 
                           class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                    <label for="set_active" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                        Set as active connection
                    </label>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button type="button" 
                        onclick="testConnection()"
                        id="testButton"
                        class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Test Connection
                </button>
                
                <button type="submit" 
                        id="submitButton"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Create Connection
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleDatabaseFields() {
    const type = document.getElementById('type').value;
    const serverFields = document.getElementById('serverFields');
    const sqliteFields = document.getElementById('sqliteFields');
    const databaseField = document.getElementById('database');
    const sqlitePathField = document.getElementById('sqlite_path');
    
    if (type === 'sqlite') {
        serverFields.classList.add('hidden');
        sqliteFields.classList.remove('hidden');
        databaseField.required = false;
        sqlitePathField.required = true;
    } else {
        serverFields.classList.remove('hidden');
        sqliteFields.classList.add('hidden');
        databaseField.required = true;
        sqlitePathField.required = false;
        
        // Set default ports
        const portField = document.getElementById('port');
        switch(type) {
            case 'mysql':
                portField.value = '3306';
                break;
            case 'postgresql':
                portField.value = '5432';
                break;
            case 'sqlsrv':
                portField.value = '1433';
                break;
        }
    }
}

function togglePassword() {
    const passwordField = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>';
    } else {
        passwordField.type = 'password';
        eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
    }
}

function getFormData() {
    const form = document.getElementById('connectionForm');
    const formData = new FormData(form);
    const data = {};
    
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    
    // Handle SQLite path
    if (data.type === 'sqlite') {
        data.database = data.sqlite_path;
    }
    
    return data;
}

function testConnection() {
    const data = getFormData();
    
    if (!validateForm(data)) {
        return;
    }
    
    const testButton = document.getElementById('testButton');
    const originalText = testButton.innerHTML;
    
    testButton.disabled = true;
    testButton.innerHTML = `
        <svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        Testing...
    `;
    
    fetch('/database/test-connection', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        showNotification('An error occurred while testing the connection.', 'error');
    })
    .finally(() => {
        testButton.disabled = false;
        testButton.innerHTML = originalText;
    });
}

function validateForm(data) {
    const errors = [];
    
    if (!data.name) errors.push('Connection name is required');
    if (!data.type) errors.push('Database type is required');
    if (!data.database) errors.push('Database name is required');
    
    if (data.type !== 'sqlite') {
        if (!data.host) errors.push('Host is required');
        if (!data.port) errors.push('Port is required');
        if (!data.username) errors.push('Username is required');
    }
    
    if (errors.length > 0) {
        showNotification(errors.join(', '), 'error');
        return false;
    }
    
    return true;
}

document.getElementById('connectionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const data = getFormData();
    
    if (!validateForm(data)) {
        return;
    }
    
    const submitButton = document.getElementById('submitButton');
    const originalText = submitButton.innerHTML;
    
    submitButton.disabled = true;
    submitButton.innerHTML = `
        <svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        Creating...
    `;
    
    fetch('/database', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            setTimeout(() => {
                window.location.href = '{{ route("database.index") }}';
            }, 1500);
        } else {
            showNotification(data.message, 'error');
            if (data.errors) {
                Object.values(data.errors).forEach(error => {
                    showNotification(error[0], 'error');
                });
            }
        }
    })
    .catch(error => {
        showNotification('An error occurred while creating the connection.', 'error');
    })
    .finally(() => {
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
    });
});

// Enhanced notification function
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-md shadow-lg transform transition-all duration-300 translate-x-full ${
        type === 'success' ? 'bg-green-500 text-white' : 
        type === 'error' ? 'bg-red-500 text-white' : 
        type === 'info' ? 'bg-blue-500 text-white' : 
        'bg-gray-500 text-white'
    }`;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Animate out and remove
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}
</script>
@endpush
@endsection
