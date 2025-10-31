@extends('layouts.dashboard')

@section('title', __('pharmacies.edit_pharmacy'))

@section('content')
<div>
    <div class="mb-6">
        <a href="{{ route('pharmacies.index') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400">
            ← {{ __('common.cancel') }}
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mt-4">{{ __('pharmacies.edit_pharmacy') }}</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <form action="{{ route('pharmacies.update', $pharmacy) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmacies.name') }}</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $pharmacy->name) }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmacies.address') }}</label>
                    <textarea id="address" name="address" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">{{ old('address', $pharmacy->address) }}</textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmacies.phone_number') }}</label>
                    <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number', $pharmacy->phone_number) }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('phone_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="city_ids" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmacies.cities') }} <span class="text-red-500">*</span></label>
                    <select id="city_ids" name="city_ids[]" multiple
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            style="min-height: 100px;">
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}" {{ in_array($city->id, old('city_ids', $pharmacy->cities->pluck('id')->toArray())) ? 'selected' : '' }}>
                                {{ $city->getTranslation('name', app()->getLocale()) }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('pharmacies.select_multiple_cities') ?? 'Hold Ctrl (or Cmd on Mac) to select multiple cities' }}</p>
                    @error('city_ids')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @error('city_ids.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmacies.image') }}</label>
                    @if($pharmacy->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $pharmacy->image) }}" alt="Current image" class="w-32 h-32 object-cover rounded">
                        </div>
                    @endif
                    <input type="file" id="image" name="image" accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="banner" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('pharmacies.banner') }}</label>
                    @if($pharmacy->banner)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $pharmacy->banner) }}" alt="Current banner" class="w-full h-48 object-cover rounded">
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
                        <input type="checkbox" id="status" name="status" value="1" {{ old('status', $pharmacy->status) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('pharmacies.status') }}: {{ __('pharmacies.active') }}</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-4">
                <a href="{{ route('pharmacies.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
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

