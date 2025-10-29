@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div>
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Dashboard</h1>
    
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Welcome back, {{ Auth::user()->name }}!</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <div class="bg-blue-50 dark:bg-blue-900/20 p-6 rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Your Role</h3>
                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                    {{ ucfirst(Auth::user()->role) }}
                </p>
            </div>
            
            <div class="bg-green-50 dark:bg-green-900/20 p-6 rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Email</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    {{ Auth::user()->email }}
                </p>
            </div>
            
            <div class="bg-purple-50 dark:bg-purple-900/20 p-6 rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Permissions</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    {{ Auth::user()->permissions->count() }} permissions
                </p>
            </div>
        </div>

        <div class="mt-8">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Quick Actions</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="#" class="block p-4 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <h4 class="font-medium text-gray-900 dark:text-white">Manage Pharmaceuticals</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">View and manage pharmaceutical inventory</p>
                </a>
                <a href="#" class="block p-4 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <h4 class="font-medium text-gray-900 dark:text-white">Manage Pharmacies</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">View and manage pharmacy locations</p>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

