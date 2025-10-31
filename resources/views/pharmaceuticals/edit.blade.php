@extends('layouts.dashboard')

@section('title', __('pharmaceuticals.edit_pharmaceutical'))

@section('content')
<div>
    <div class="mb-6">
        <a href="{{ route('pharmaceuticals.index') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400">
            ← {{ __('common.cancel') }}
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mt-4">{{ __('pharmaceuticals.edit_pharmaceutical') }}</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <form action="{{ route('pharmaceuticals.update', $pharmaceutical) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="pharmaceutical_category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmaceuticals.category') }}</label>
                    <select id="pharmaceutical_category_id" name="pharmaceutical_category_id"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                        <option value="">{{ __('pharmaceuticals.select_category') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('pharmaceutical_category_id', $pharmaceutical->pharmaceutical_category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->getTranslation('name', app()->getLocale()) }}
                            </option>
                        @endforeach
                    </select>
                    @error('pharmaceutical_category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmaceuticals.price') }}</label>
                    <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $pharmaceutical->price) }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name_ar" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmaceuticals.name_ar') }}</label>
                    <input type="text" id="name_ar" name="name[ar]" value="{{ old('name.ar', $pharmaceutical->getTranslation('name', 'ar')) }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('name.ar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name_en" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmaceuticals.name_en') }}</label>
                    <input type="text" id="name_en" name="name[en]" value="{{ old('name.en', $pharmaceutical->getTranslation('name', 'en')) }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('name.en')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description_ar" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmaceuticals.description_ar') }}</label>
                    <textarea id="description_ar" name="description[ar]" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">{{ old('description.ar', $pharmaceutical->getTranslation('description', 'ar')) }}</textarea>
                    @error('description.ar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description_en" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmaceuticals.description_en') }}</label>
                    <textarea id="description_en" name="description[en]" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">{{ old('description.en', $pharmaceutical->getTranslation('description', 'en')) }}</textarea>
                    @error('description.en')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="flex items-center">
                        <input type="checkbox" id="status" name="status" value="1" {{ old('status', $pharmaceutical->status) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('pharmaceuticals.status') }}: {{ __('pharmaceuticals.active') }}</span>
                    </label>
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmaceuticals.upload_image') }}</label>
                    @if($pharmaceutical->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $pharmaceutical->image) }}" alt="Current image" class="w-32 h-32 object-cover rounded">
                        </div>
                    @endif
                    <input type="file" id="image" name="image" accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-4">
                <a href="{{ route('pharmaceuticals.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                    {{ __('common.cancel') }}
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    {{ __('common.update') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

