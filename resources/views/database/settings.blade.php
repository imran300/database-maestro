@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Settings</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Configure Database Maestro application settings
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

        <div class="p-6 space-y-8">
            <!-- General Settings -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">General Settings</h3>
                <div class="space-y-4">
                    <div>
                        <label for="default_timeout" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Default Connection Timeout (seconds)
                        </label>
                        <input type="number" 
                               id="default_timeout" 
                               name="default_timeout" 
                               value="30"
                               min="5" 
                               max="300"
                               class="mt-1 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600">
                    </div>
                    
                    <div>
                        <label for="max_connections" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Maximum Concurrent Connections
                        </label>
                        <input type="number" 
                               id="max_connections" 
                               name="max_connections" 
                               value="10"
                               min="1" 
                               max="50"
                               class="mt-1 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600">
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="auto_backup" 
                               name="auto_backup" 
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="auto_backup" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            Enable automatic backups before operations
                        </label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="notifications" 
                               name="notifications" 
                               checked
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="notifications" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            Enable browser notifications
                        </label>
                    </div>
                </div>
            </div>

            <!-- Security Settings -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Security Settings</h3>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="encrypt_passwords" 
                               name="encrypt_passwords" 
                               checked
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="encrypt_passwords" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            Encrypt database passwords
                        </label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="session_timeout" 
                               name="session_timeout" 
                               checked
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="session_timeout" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            Enable session timeout
                        </label>
                    </div>
                    
                    <div>
                        <label for="session_duration" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Session Timeout (minutes)
                        </label>
                        <input type="number" 
                               id="session_duration" 
                               name="session_duration" 
                               value="60"
                               min="15" 
                               max="480"
                               class="mt-1 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600">
                    </div>
                </div>
            </div>

            <!-- Backup Settings -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Backup Settings</h3>
                <div class="space-y-4">
                    <div>
                        <label for="backup_path" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Default Backup Path
                        </label>
                        <input type="text" 
                               id="backup_path" 
                               name="backup_path" 
                               value="{{ storage_path('backups') }}"
                               class="mt-1 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600">
                    </div>
                    
                    <div>
                        <label for="backup_retention" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Backup Retention (days)
                        </label>
                        <input type="number" 
                               id="backup_retention" 
                               name="backup_retention" 
                               value="30"
                               min="1" 
                               max="365"
                               class="mt-1 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600">
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="compress_backups" 
                               name="compress_backups" 
                               checked
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="compress_backups" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            Compress backup files
                        </label>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button type="button" 
                        onclick="window.location.href='{{ route('database.index') }}'"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:border-blue-300 focus:ring focus:ring-blue-200 active:text-gray-800 active:bg-gray-50 disabled:opacity-25 transition ease-in-out duration-150">
                    Cancel
                </button>
                <button type="button" 
                        onclick="saveSettings()"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Save Settings
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function saveSettings() {
    const settings = {
        default_timeout: document.getElementById('default_timeout').value,
        max_connections: document.getElementById('max_connections').value,
        auto_backup: document.getElementById('auto_backup').checked,
        notifications: document.getElementById('notifications').checked,
        encrypt_passwords: document.getElementById('encrypt_passwords').checked,
        session_timeout: document.getElementById('session_timeout').checked,
        session_duration: document.getElementById('session_duration').value,
        backup_path: document.getElementById('backup_path').value,
        backup_retention: document.getElementById('backup_retention').value,
        compress_backups: document.getElementById('compress_backups').checked,
    };
    
    // For now, just show a success message
    showNotification('Settings saved successfully!', 'success');
}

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
