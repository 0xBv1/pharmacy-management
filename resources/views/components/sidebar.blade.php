<div id="sidebar" class="bg-white dark:bg-gray-800 {{ app()->getLocale() === 'ar' ? 'border-l' : 'border-r' }} border-gray-200 dark:border-gray-700 w-64 h-[calc(100vh-4rem)] fixed top-16 {{ app()->getLocale() === 'ar' ? 'right-0' : 'left-0' }} z-40 transform transition-transform duration-300 ease-in-out overflow-y-auto {{ app()->getLocale() === 'ar' ? 'translate-x-full lg:translate-x-0' : '-translate-x-full lg:translate-x-0' }}">
    <nav class="mt-5 px-2">
        <div class="space-y-1">
            <!-- Dashboard Link -->
            <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                <svg class="{{ app()->getLocale() === 'ar' ? 'ml-3' : 'mr-3' }} h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="truncate">{{ __('dashboard.dashboard') }}</span>
            </a>

            <!-- Pharmaceutical Categories -->
            @can('read pharmaceutical-categories')
            <a href="{{ route('pharmaceutical-categories.index') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('pharmaceutical-categories.*') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                <svg class="{{ app()->getLocale() === 'ar' ? 'ml-3' : 'mr-3' }} h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                <span class="truncate">{{ __('pharmaceuticals.pharmaceutical_categories') }}</span>
            </a>
            @endcan

            <!-- Pharmaceuticals -->
            @can('read pharmaceuticals')
            <a href="{{ route('pharmaceuticals.index') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('pharmaceuticals.*') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                <svg class="{{ app()->getLocale() === 'ar' ? 'ml-3' : 'mr-3' }} h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
                <span class="truncate">{{ __('pharmaceuticals.pharmaceuticals') }}</span>
            </a>
            @endcan

            <!-- Separator -->
            @canany(['read pharmaceutical-categories', 'read pharmaceuticals', 'read pharmacies', 'read cities'])
            <div class="border-t border-gray-200 dark:border-gray-700 my-4"></div>
            @endcanany

            <!-- Cities -->
            @can('read cities')
            <a href="{{ route('cities.index') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('cities.*') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                <svg class="{{ app()->getLocale() === 'ar' ? 'ml-3' : 'mr-3' }} h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="truncate">{{ __('cities.cities') }}</span>
            </a>
            @endcan

            <!-- Pharmacies -->
            @can('read pharmacies')
            <a href="{{ route('pharmacies.index') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('pharmacies.*') ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                <svg class="{{ app()->getLocale() === 'ar' ? 'ml-3' : 'mr-3' }} h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2</path>
                </svg>
                <span class="truncate">{{ __('pharmacies.pharmacies') }}</span>
            </a>
            @endcan
        </div>
    </nav>
</div>
