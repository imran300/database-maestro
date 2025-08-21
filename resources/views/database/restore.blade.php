@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Database Restore</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Restore databases from backup files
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

        <form id="restoreForm" class="p-6 space-y-6">
            @csrf
            
            <!-- Connection Selection -->
            <div>
                <label for="connection_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Target Database Connection <span class="text-red-500">*</span>
                </label>
                <div class="mt-1">
                    <select name="connection_id" 
                            id="connection_id" 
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

            <!-- Backup File Upload -->
            <div>
                <label for="backup_file" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Backup File <span class="text-red-500">*</span>
                </label>
                <div class="mt-1">
                    <input type="file" 
                           name="backup_file" 
                           id="backup_file" 
                           required
                           accept=".sql,.txt,.gz,.zip"
                           class="shadow-sm block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600">
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Select a backup file to restore (.sql, .txt, .gz, .zip)
                </p>
            </div>

            <!-- Restore Options -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Restore Options</h3>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="drop_existing" 
                               name="drop_existing" 
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="drop_existing" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            Drop existing tables before restore
                        </label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="create_backup" 
                               name="create_backup" 
                               checked
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="create_backup" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            Create backup before restore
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                    </svg>
                    Restore Database
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('restoreForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<svg class="animate-spin w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>Restoring...';
    submitBtn.disabled = true;
    
    fetch('{{ route("database.restore.perform") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        },
        body: formData,
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            // Reset form
            document.getElementById('restoreForm').reset();
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        showNotification('An error occurred while restoring the database.', 'error');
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
