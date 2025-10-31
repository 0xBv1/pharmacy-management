@extends('layouts.dashboard')

@section('title', __('settings.settings'))

@section('content')
<div>
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('settings.settings') }}</h1>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                @foreach($settings as $setting)
                <div class="border-b border-gray-200 dark:border-gray-700 pb-6 last:border-0">
                    <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ $setting->description ?? ucfirst(str_replace('_', ' ', $setting->key)) }}
                    </label>
                    
                    @if($setting->type === 'textarea')
                        <textarea 
                            id="setting_{{ $setting->key }}" 
                            name="{{ $setting->key }}" 
                            rows="3"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        >{{ old($setting->key, $setting->value) }}</textarea>
                    @elseif($setting->type === 'image')
                        <div class="space-y-2">
                            @if($setting->value)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $setting->value) }}" alt="{{ $setting->description }}" class="w-32 h-32 object-cover rounded">
                                </div>
                            @endif
                            <input 
                                type="file" 
                                id="setting_{{ $setting->key }}" 
                                name="{{ $setting->key }}" 
                                accept="image/*"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('settings.current_image') }}: {{ $setting->value ?? __('settings.no_image') }}</p>
                        </div>
                    @else
                        <input 
                            type="text" 
                            id="setting_{{ $setting->key }}" 
                            name="{{ $setting->key }}" 
                            value="{{ old($setting->key, $setting->value) }}"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        >
                    @endif
                    
                    @error($setting->key)
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-end space-x-4">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    {{ __('common.save') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

