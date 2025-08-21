@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Database Comparison</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Compare schemas and data between different database connections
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

        <form id="compareForm" class="p-6 space-y-6">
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

            <!-- Compare Type -->
            <div>
                <label for="compare_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Comparison Type <span class="text-red-500">*</span>
                </label>
                <div class="mt-1">
                    <select name="compare_type" 
                            id="compare_type" 
                            required
                            class="shadow-sm block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-2 focus:border-blue-600">
                        <option value="">Select comparison type</option>
                        <option value="schema">Schema Only</option>
                        <option value="data">Data Only</option>
                        <option value="full">Full Comparison</option>
                    </select>
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Choose what type of comparison to perform
                </p>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Start Comparison
                </button>
            </div>
        </form>
    </div>

    <!-- Comparison Results -->
    <div id="comparisonResults" class="mt-8 bg-white dark:bg-gray-800 shadow rounded-lg hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Comparison Results</h3>
        </div>
        <div class="p-6">
            <div id="resultsContent">
                <!-- Results will be populated here -->
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('compareForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<svg class="animate-spin w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>Comparing...';
    submitBtn.disabled = true;
    
    fetch('{{ route("database.compare.perform") }}', {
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
            showComparisonResults(data);
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        showNotification('An error occurred during comparison.', 'error');
    })
    .finally(() => {
        // Restore button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

function showComparisonResults(data) {
    const resultsDiv = document.getElementById('comparisonResults');
    const contentDiv = document.getElementById('resultsContent');
    
    let html = `
        <div class="space-y-4">
            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                <div class="flex">
                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-green-800 dark:text-green-200">Comparison Completed</h3>
                        <p class="mt-1 text-sm text-green-700 dark:text-green-300">${data.message}</p>
                    </div>
                </div>
            </div>
    `;
    
    if (data.differences) {
        html += `
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                <div class="flex">
                    <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">Differences Found</h3>
                        <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-300">
        `;
        
        if (data.differences.tables) {
            html += `<p><strong>Tables:</strong> ${data.differences.tables.join(', ')}</p>`;
        }
        if (data.differences.columns) {
            html += `<p><strong>Columns:</strong> ${data.differences.columns.join(', ')}</p>`;
        }
        if (data.differences.data) {
            html += `<p><strong>Data:</strong> ${data.differences.data.join(', ')}</p>`;
        }
        
        html += `
                        </div>
                    </div>
                </div>
            </div>
        `;
    }
    
    html += '</div>';
    contentDiv.innerHTML = html;
    resultsDiv.classList.remove('hidden');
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
