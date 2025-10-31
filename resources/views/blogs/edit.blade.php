@extends('layouts.dashboard')

@section('title', __('blogs.edit_blog'))

@section('content')
<div>
    <div class="mb-6">
        <a href="{{ route('blogs.index') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400">
            ← {{ __('common.cancel') }}
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mt-4">{{ __('blogs.edit_blog') }}</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <form action="{{ route('blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="blog_category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('blogs.category') }}</label>
                    <select id="blog_category_id" name="blog_category_id"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                        <option value="">{{ __('blogs.select_category') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('blog_category_id', $blog->blog_category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->getTranslation('name', app()->getLocale()) }}
                            </option>
                        @endforeach
                    </select>
                    @error('blog_category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('blogs.published_at') }}</label>
                    <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : '') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('published_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="title_ar" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('blogs.title_ar') }}</label>
                    <input type="text" id="title_ar" name="title[ar]" value="{{ old('title.ar', $blog->getTranslation('title', 'ar')) }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('title.ar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="title_en" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('blogs.title_en') }}</label>
                    <input type="text" id="title_en" name="title[en]" value="{{ old('title.en', $blog->getTranslation('title', 'en')) }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('title.en')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description_ar" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('blogs.description_ar') }}</label>
                    <textarea id="description_ar" name="description[ar]" rows="5"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">{{ old('description.ar', $blog->getTranslation('description', 'ar')) }}</textarea>
                    @error('description.ar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description_en" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('blogs.description_en') }}</label>
                    <textarea id="description_en" name="description[en]" rows="5"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">{{ old('description.en', $blog->getTranslation('description', 'en')) }}</textarea>
                    @error('description.en')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('blogs.image') }}</label>
                    @if($blog->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="Current image" class="w-32 h-32 object-cover rounded">
                        </div>
                    @endif
                    <input type="file" id="image" name="image" accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="banner" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('blogs.banner') }}</label>
                    @if($blog->banner)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $blog->banner) }}" alt="Current banner" class="w-full h-48 object-cover rounded">
                        </div>
                    @endif
                    <input type="file" id="banner" name="banner" accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('banner')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="status" class="flex items-center">
                        <input type="checkbox" id="status" name="status" value="1" {{ old('status', $blog->status) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('blogs.status') }}: {{ __('blogs.active') }}</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-4">
                <a href="{{ route('blogs.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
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



