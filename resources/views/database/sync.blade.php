@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Database Synchronization</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Synchronize data between different database connections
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

        <form id="syncForm" class="p-6 space-y-6">
            @csrf
            
            <!-- Source Connection -->
            <div>
                <label for="source_connection" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Source Connection <span class="text-red-500">*</span>
                </label>
                <div class="mt-1">
                    <select name="source_connection" 
                            id="source_connection" 
                            required
                            class="shadow-sm block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600">
                        <option value="">Select source connection</option>
                        @foreach($connections as $connection)
                            <option value="{{ $connection->id }}">
                                {{ $connection->name }} ({{ strtoupper($connection->type) }} - {{ $connection->database }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Target Connection -->
            <div>
                <label for="target_connection" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Target Connection <span class="text-red-500">*</span>
                </label>
                <div class="mt-1">
                    <select name="target_connection" 
                            id="target_connection" 
                            required
                            class="shadow-sm block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600">
                        <option value="">Select target connection</option>
                        @foreach($connections as $connection)
                            <option value="{{ $connection->id }}">
                                {{ $connection->name }} ({{ strtoupper($connection->type) }} - {{ $connection->database }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Sync Type -->
            <div>
                <label for="sync_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Synchronization Type <span class="text-red-500">*</span>
                </label>
                <div class="mt-1">
                    <select name="sync_type" 
                            id="sync_type" 
                            required
                            onchange="toggleTableField()"
                            class="shadow-sm block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600">
                        <option value="">Select sync type</option>
                        <option value="full">Full Database Sync</option>
                        <option value="schema">Schema Only</option>
                        <option value="data">Data Only</option>
                        <option value="table">Specific Table</option>
                    </select>
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Choose what type of synchronization to perform
                </p>
            </div>

            <!-- Table Name (for table-specific sync) -->
            <div id="tableField" class="hidden">
                <label for="table_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Table Name <span class="text-red-500">*</span>
                </label>
                <div class="mt-1">
                    <input type="text" 
                           name="table_name" 
                           id="table_name" 
                           class="shadow-sm block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600"
                           placeholder="e.g., users, posts, products">
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Specify the table to synchronize
                </p>
            </div>

            <!-- Sync Options -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Sync Options</h3>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="dry_run" 
                               name="dry_run" 
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="dry_run" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            Dry Run (Preview changes without applying)
                        </label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="backup_before" 
                               name="backup_before" 
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="backup_before" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            Create backup before sync
                        </label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="continue_on_error" 
                               name="continue_on_error" 
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="continue_on_error" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            Continue on error (skip failed operations)
                        </label>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3">
                <button type="button" 
                        onclick="window.location.href='{{ route('database.index') }}'"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:border-blue-300 focus:ring focus:ring-blue-200 active:text-gray-800 active:bg-gray-50 disabled:opacity-25 transition ease-in-out duration-150">
                    Cancel
                </button>
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Start Synchronization
                </button>
            </div>
        </form>
    </div>

    <!-- Sync History -->
    <div class="mt-8 bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Recent Sync Operations</h3>
        </div>
        <div class="p-6">
            <div class="text-center text-gray-500 dark:text-gray-400">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <p class="mt-2 text-sm">No sync operations yet</p>
                <p class="text-xs">Sync operations will appear here</p>
            </div>
        </div>
    </div>
</div>

<script>
function toggleTableField() {
    const syncType = document.getElementById('sync_type').value;
    const tableField = document.getElementById('tableField');
    const tableName = document.getElementById('table_name');
    
    if (syncType === 'table') {
        tableField.classList.remove('hidden');
        tableName.required = true;
    } else {
        tableField.classList.add('hidden');
        tableName.required = false;
    }
}

document.getElementById('syncForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<svg class="animate-spin w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>Syncing...';
    submitBtn.disabled = true;
    
    fetch('{{ route("database.sync.perform") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(Object.fromEntries(formData)),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            // Reset form
            document.getElementById('syncForm').reset();
            document.getElementById('tableField').classList.add('hidden');
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        showNotification('An error occurred during synchronization.', 'error');
    })
    .finally(() => {
        // Restore button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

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
@endsection
