@extends('layouts.dashboard')

@section('title', __('dashboard.dashboard'))

@section('content')

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">{{ __('dashboard.welcome_back', ['name' => Auth::user()->name]) }}</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <div class="bg-blue-50 dark:bg-blue-900/20 p-6 rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">{{ __('dashboard.your_role') }}</h3>
                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                    {{ ucfirst(Auth::user()->role) }}
                </p>
            </div>
            
            <div class="bg-green-50 dark:bg-green-900/20 p-6 rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">{{ __('dashboard.email') }}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    {{ Auth::user()->email }}
                </p>
            </div>
            
            <div class="bg-purple-50 dark:bg-purple-900/20 p-6 rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">{{ __('dashboard.permissions') }}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    {{ trans_choice('dashboard.permissions_count', Auth::user()->permissions->count(), ['count' => Auth::user()->permissions->count()]) }}
                </p>
            </div>
        </div>

        <div class="mt-8">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('dashboard.quick_actions') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @can('read pharmaceuticals')
                <a href="{{ route('pharmaceuticals.index') }}" class="block p-4 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <h4 class="font-medium text-gray-900 dark:text-white">{{ __('dashboard.manage_pharmaceuticals') }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('dashboard.manage_pharmaceuticals_desc') }}</p>
                </a>
                @endcan
                @can('read pharmaceutical-categories')
                <a href="{{ route('pharmaceutical-categories.index') }}" class="block p-4 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <h4 class="font-medium text-gray-900 dark:text-white">{{ __('pharmaceuticals.pharmaceutical_categories') }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('dashboard.manage_categories_desc') }}</p>
                </a>
                @endcan
                @can('read cities')
                <a href="{{ route('cities.index') }}" class="block p-4 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <h4 class="font-medium text-gray-900 dark:text-white">{{ __('dashboard.manage_cities') }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('dashboard.manage_cities_desc') }}</p>
                </a>
                @endcan
                @can('read pharmacies')
                <a href="{{ route('pharmacies.index') }}" class="block p-4 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <h4 class="font-medium text-gray-900 dark:text-white">{{ __('dashboard.manage_pharmacies') }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('dashboard.manage_pharmacies_desc') }}</p>
                </a>
                @endcan
                @can('read blogs')
                <a href="{{ route('blogs.index') }}" class="block p-4 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <h4 class="font-medium text-gray-900 dark:text-white">{{ __('dashboard.manage_blogs') }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('dashboard.manage_blogs_desc') }}</p>
                </a>
                @endcan
                @can('read blog-categories')
                <a href="{{ route('blog-categories.index') }}" class="block p-4 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <h4 class="font-medium text-gray-900 dark:text-white">{{ __('blogs.blog_categories') }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('dashboard.manage_blog_categories_desc') }}</p>
                </a>
                @endcan
                
                @if(Auth::user()->hasRole('admin'))
                <a href="{{ route('users.index') }}" class="block p-4 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <h4 class="font-medium text-gray-900 dark:text-white">{{ __('dashboard.manage_users') }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('dashboard.manage_users_desc') }}</p>
                </a>
                
                <a href="{{ route('settings.index') }}" class="block p-4 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <h4 class="font-medium text-gray-900 dark:text-white">{{ __('dashboard.manage_settings') }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('dashboard.manage_settings_desc') }}</p>
                </a>
                @endif
            </div>
        </div>
    </div>
@endsection
