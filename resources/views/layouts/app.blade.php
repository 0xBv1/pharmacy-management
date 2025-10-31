<!DOCTYPE html>
<html class="light" lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Laravel'))</title>
    
    @stack('head')
    
    <!-- Default Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    
    <style>
        .material-symbols-outlined {
            font-variation-settings:
            'FILL' 0,
            'wght' 400,
            'GRAD' 0,
            'opsz' 24
        }
        [dir="rtl"] .rtl-flip {
            transform: scaleX(-1);
        }
        [x-cloak] { display: none !important; }
        
        /* Ensure proper dark mode transitions */
        * {
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }
        
         /* Fix for DataTables in dark mode */
         .dataTables_wrapper {
             color: inherit;
         }
         
         .dataTables_wrapper .dataTables_length,
         .dataTables_wrapper .dataTables_filter,
         .dataTables_wrapper .dataTables_info,
         .dataTables_wrapper .dataTables_processing,
         .dataTables_wrapper .dataTables_paginate {
             color: #6b7280 !important;
         }
         
         .dataTables_wrapper .dataTables_length select,
         .dataTables_wrapper .dataTables_filter input {
             background-color: white;
             border-color: #d1d5db;
             color: #111827;
         }
         
         .dark .dataTables_wrapper .dataTables_length,
         .dark .dataTables_wrapper .dataTables_filter,
         .dark .dataTables_wrapper .dataTables_info,
         .dark .dataTables_wrapper .dataTables_processing,
         .dark .dataTables_wrapper .dataTables_paginate {
             color: #d1d5db !important;
         }
         
         .dark .dataTables_wrapper .dataTables_length select,
         .dark .dataTables_wrapper .dataTables_filter input {
             background-color: #374151;
             border-color: #4b5563;
             color: #f9fafb;
         }
         
         .dark .dataTables_wrapper table.dataTable {
             background-color: #1f2937;
             color: #f9fafb;
         }
         
         .dark .dataTables_wrapper table.dataTable thead th {
             background-color: #374151;
             color: #d1d5db;
             border-color: #4b5563;
         }
         
         .dark .dataTables_wrapper table.dataTable tbody td {
             border-color: #4b5563;
         }
         
         .dark .dataTables_wrapper table.dataTable tbody tr:hover {
             background-color: #374151;
         }
         
         .dark .dataTables_wrapper .dataTables_paginate .paginate_button {
             color: #d1d5db !important;
         }
         
         .dark .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
             background-color: #4b5563 !important;
             color: #f9fafb !important;
         }
         
         .dark .dataTables_wrapper .dataTables_paginate .paginate_button.current {
             background-color: #3b82f6 !important;
             color: white !important;
         }
    </style>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#136dec",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101822",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    
    @stack('styles')
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200">
    
    @auth
    <!-- Navbar (only for authenticated users) -->
    <nav x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-50 w-full bg-white dark:bg-background-dark border-b border-slate-200 dark:border-slate-800">
        <div class="px-3 sm:px-4 md:px-6 lg:px-8">
            <div class="mx-auto flex h-14 sm:h-16 max-w-7xl items-center justify-between gap-2 sm:gap-4">
                <!-- Logo/Brand -->
                <div class="flex flex-1 items-center gap-2 sm:gap-3 md:gap-4 min-w-0">
                    <div class="text-primary size-6 sm:size-7 flex-shrink-0">
                        <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                            <path d="M13.8261 30.5736C16.7203 29.8826 20.2244 29.4783 24 29.4783C27.7756 29.4783 31.2797 29.8826 34.1739 30.5736C36.9144 31.2278 39.9967 32.7669 41.3563 33.8352L24.8486 7.36089C24.4571 6.73303 23.5429 6.73303 23.1514 7.36089L6.64374 33.8352C8.00331 32.7669 11.0856 31.2278 13.8261 30.5736Z" fill="currentColor"></path>
                            <path clip-rule="evenodd" d="M39.998 35.764C39.9944 35.7463 39.9875 35.7155 39.9748 35.6706C39.9436 35.5601 39.8949 35.4259 39.8346 35.2825C39.8168 35.2403 39.7989 35.1993 39.7813 35.1602C38.5103 34.2887 35.9788 33.0607 33.7095 32.5189C30.9875 31.8691 27.6413 31.4783 24 31.4783C20.3587 31.4783 17.0125 31.8691 14.2905 32.5189C12.0012 33.0654 9.44505 34.3104 8.18538 35.1832C8.17384 35.2075 8.16216 35.233 8.15052 35.2592C8.09919 35.3751 8.05721 35.4886 8.02977 35.589C8.00356 35.6848 8.00039 35.7333 8.00004 35.7388C8.00004 35.739 8 35.7393 8.00004 35.7388C8.00004 35.7641 8.0104 36.0767 8.68485 36.6314C9.34546 37.1746 10.4222 37.7531 11.9291 38.2772C14.9242 39.319 19.1919 40 24 40C28.8081 40 33.0758 39.319 36.0709 38.2772C37.5778 37.7531 38.6545 37.1746 39.3151 36.6314C39.9006 36.1499 39.9857 35.8511 39.998 35.764ZM4.95178 32.7688L21.4543 6.30267C22.6288 4.4191 25.3712 4.41909 26.5457 6.30267L43.0534 32.777C43.0709 32.8052 43.0878 32.8338 43.104 32.8629L41.3563 33.8352C43.104 32.8629 43.1038 32.8626 43.104 32.8629L43.1051 32.865L43.1065 32.8675L43.1101 32.8739L43.1199 32.8918C43.1276 32.906 43.1377 32.9246 43.1497 32.9473C43.1738 32.9925 43.2062 33.0545 43.244 33.1299C43.319 33.2792 43.4196 33.489 43.5217 33.7317C43.6901 34.1321 44 34.9311 44 35.7391C44 37.4427 43.003 38.7775 41.8558 39.7209C40.6947 40.6757 39.1354 41.4464 37.385 42.0552C33.8654 43.2794 29.133 44 24 44C18.867 44 14.1346 43.2794 10.615 42.0552C8.86463 41.4464 7.30529 40.6757 6.14419 39.7209C4.99695 38.7775 3.99999 37.4427 3.99999 35.7391C3.99999 34.8725 4.29264 34.0922 4.49321 33.6393C4.60375 33.3898 4.71348 33.1804 4.79687 33.0311C4.83898 32.9556 4.87547 32.8935 4.9035 32.8471C4.91754 32.8238 4.92954 32.8043 4.93916 32.7889L4.94662 32.777L4.95178 32.7688ZM35.9868 29.004L24 9.77997L12.0131 29.004C12.4661 28.8609 12.9179 28.7342 13.3617 28.6282C16.4281 27.8961 20.0901 27.4783 24 27.4783C27.9099 27.4783 31.5719 27.8961 34.6383 28.6282C35.082 28.7342 35.5339 28.8609 35.9868 29.004Z" fill="currentColor" fill-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h1 class="text-base sm:text-lg md:text-xl font-bold tracking-tight text-slate-900 dark:text-white truncate">
                        <a href="{{ route('dashboard') }}" class="hover:text-primary transition-colors">
                            {{ __('dashboard.pharmacy_management') }}
                        </a>
                    </h1>
                </div>

                <!-- Desktop Navigation -->
                <nav class="hidden items-center gap-4 xl:gap-6 2xl:gap-8 lg:flex">
                    <!-- Dashboard Link -->
                    <a href="{{ route('dashboard') }}" class="text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('dashboard') ? 'text-primary dark:text-primary' : '' }}">
                        {{ __('dashboard.dashboard') }}
                    </a>

                    <!-- Pharmaceuticals Dropdown -->
                    @can('read pharmaceuticals')
                    <div class="group relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-1 text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('pharmaceuticals.*') ? 'text-primary dark:text-primary' : '' }}">
                            <span>{{ __('pharmaceuticals.pharmaceuticals') }}</span>
                            <span class="material-symbols-outlined text-base transition-transform rtl-flip" :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute {{ app()->getLocale() === 'ar' ? 'right-0' : 'left-0' }} top-full mt-2 w-56 origin-top-left rounded-lg bg-white dark:bg-slate-800 shadow-lg ring-1 ring-slate-200 dark:ring-slate-700 z-50"
                             style="display: none;">
                            <div class="py-2">
                                @can('read pharmaceuticals')
                                <a href="{{ route('pharmaceuticals.index') }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors">
                                    {{ __('pharmaceuticals.pharmaceuticals') }}
                                </a>
                                @endcan
                                @can('read pharmaceutical-categories')
                                <a href="{{ route('pharmaceutical-categories.index') }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors">
                                    {{ __('pharmaceuticals.pharmaceutical_categories') }}
                                </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                    @endcan

                    <!-- Pharmaceutical Categories Link (if no pharmaceuticals permission) -->
                    @cannot('read pharmaceuticals')
                        @can('read pharmaceutical-categories')
                        <a href="{{ route('pharmaceutical-categories.index') }}" class="text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('pharmaceutical-categories.*') ? 'text-primary dark:text-primary' : '' }}">
                            {{ __('pharmaceuticals.pharmaceutical_categories') }}
                        </a>
                        @endcan
                    @endcannot

                    <!-- Pharmacies Dropdown -->
                    @can('read pharmacies')
                    <div class="group relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-1 text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('pharmacies.*') ? 'text-primary dark:text-primary' : '' }}">
                            <span>{{ __('pharmacies.pharmacies') }}</span>
                            <span class="material-symbols-outlined text-base transition-transform rtl-flip" :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute {{ app()->getLocale() === 'ar' ? 'right-0' : 'left-0' }} top-full mt-2 w-56 origin-top-left rounded-lg bg-white dark:bg-slate-800 shadow-lg ring-1 ring-slate-200 dark:ring-slate-700 z-50"
                             style="display: none;">
                            <div class="py-2">
                                @can('read pharmacies')
                                <a href="{{ route('pharmacies.index') }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors">
                                    {{ __('pharmacies.pharmacies') }}
                                </a>
                                @endcan
                                @can('read cities')
                                <a href="{{ route('cities.index') }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors">
                                    {{ __('cities.cities') }}
                                </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                    @endcan

                    <!-- Cities Link (if no pharmacies permission but has cities permission) -->
                    @cannot('read pharmacies')
                        @can('read cities')
                        <a href="{{ route('cities.index') }}" class="text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('cities.*') ? 'text-primary dark:text-primary' : '' }}">
                            {{ __('cities.cities') }}
                        </a>
                        @endcan
                    @endcannot

                    <!-- Blogs Dropdown -->
                    @can('read blogs')
                    <div class="group relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-1 text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('blogs.*') || request()->routeIs('blog-categories.*') ? 'text-primary dark:text-primary' : '' }}">
                            <span>{{ __('blogs.blogs') }}</span>
                            <span class="material-symbols-outlined text-base transition-transform rtl-flip" :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute {{ app()->getLocale() === 'ar' ? 'right-0' : 'left-0' }} top-full mt-2 w-56 origin-top-left rounded-lg bg-white dark:bg-slate-800 shadow-lg ring-1 ring-slate-200 dark:ring-slate-700 z-50"
                             style="display: none;">
                            <div class="py-2">
                                @can('read blogs')
                                <a href="{{ route('blogs.index') }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors">
                                    {{ __('blogs.blogs') }}
                                </a>
                                @endcan
                                @can('read blog-categories')
                                <a href="{{ route('blog-categories.index') }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors">
                                    {{ __('blogs.blog_categories') }}
                                </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                    @endcan

                    <!-- Admin Links -->
                    @if(auth()->check() && auth()->user()->hasRole('admin'))
                    <div class="group relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-1 text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('users.*') || request()->routeIs('settings.*') ? 'text-primary dark:text-primary' : '' }}">
                            <span>{{ __('dashboard.admin') }}</span>
                            <span class="material-symbols-outlined text-base transition-transform rtl-flip" :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute {{ app()->getLocale() === 'ar' ? 'right-0' : 'left-0' }} top-full mt-2 w-56 origin-top-left rounded-lg bg-white dark:bg-slate-800 shadow-lg ring-1 ring-slate-200 dark:ring-slate-700 z-50"
                             style="display: none;">
                            <div class="py-2">
                                <a href="{{ route('users.index') }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors">
                                    {{ __('dashboard.manage_users') }}
                                </a>
                                <a href="{{ route('settings.index') }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors">
                                    {{ __('dashboard.manage_settings') }}
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                </nav>

                <!-- Search Bar -->
                <div class="hidden xl:flex flex-1 justify-center px-4 lg:px-8 max-w-lg mx-auto">
                    <div class="relative w-full">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg">search</span>
                        <input class="w-full rounded-full border border-slate-200 bg-slate-50 py-1.5 sm:py-2 pl-9 sm:pl-10 pr-3 sm:pr-4 text-sm text-slate-800 placeholder-slate-400 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:placeholder-slate-500" placeholder="{{ __('dashboard.search_placeholder') }}" type="search"/>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center gap-2 sm:gap-3 md:gap-4">
                    <!-- Location Button - Hidden on small screens -->
                    <button class="hidden md:flex h-9 sm:h-10 w-9 sm:w-10 cursor-pointer items-center justify-center overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-primary/10 hover:text-primary dark:hover:bg-primary/20 dark:hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-xl sm:text-2xl">location_on</span>
                    </button>
                    
<!-- Theme Toggle Button -->
<button onclick="toggleTheme()" class="flex h-9 sm:h-10 w-9 sm:w-10 cursor-pointer items-center justify-center overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-primary/10 hover:text-primary dark:hover:bg-primary/20 dark:hover:text-primary transition-colors" type="button" aria-label="{{ __('dashboard.toggle_theme') }}">
    <span class="material-symbols-outlined text-xl sm:text-2xl theme-icon-light">light_mode</span>
    <span class="material-symbols-outlined text-xl sm:text-2xl theme-icon-dark hidden">dark_mode</span>
</button>
                    <div class="group relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-1.5 sm:gap-2">
                            <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-8 sm:size-9 md:size-10 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-semibold text-sm sm:text-base flex-shrink-0">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="hidden lg:inline text-sm font-medium text-slate-700 dark:text-slate-300 truncate max-w-[120px] xl:max-w-none">{{ Auth::user()->name }}</span>
                            <span class="material-symbols-outlined text-base text-slate-500 dark:text-slate-400 hidden lg:inline transition-transform rtl-flip" :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute {{ app()->getLocale() === 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-48 origin-top-right rounded-lg bg-white dark:bg-slate-800 shadow-lg ring-1 ring-slate-200 dark:ring-slate-700 z-50"
                             style="display: none;">
                            <div class="py-2">
                                <div class="px-4 py-2 text-sm text-slate-700 dark:text-slate-300 border-b border-slate-200 dark:border-slate-700">
                                    <div class="font-medium">{{ Auth::user()->name }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</div>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-3 w-full text-left px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined text-xl">logout</span>
                                        <span>{{ __('dashboard.logout') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="lg:hidden flex items-center gap-2">
                    <!-- Mobile Search Toggle (XL screens) -->
                    <button x-data="{ searchOpen: false }" @click="searchOpen = !searchOpen" type="button" class="xl:hidden inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary">
                        <span class="material-symbols-outlined text-xl">search</span>
                    </button>
                    
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary" aria-label="Toggle menu">
                        <svg x-show="!mobileMenuOpen" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileMenuOpen" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-100"
             x-transition:enter-start="transform opacity-0 scale-95"
             x-transition:enter-end="transform opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-75"
             x-transition:leave-start="transform opacity-100 scale-100"
             x-transition:leave-end="transform opacity-0 scale-95"
             class="lg:hidden border-t border-slate-200 dark:border-slate-700 bg-white dark:bg-background-dark max-h-[calc(100vh-4rem)] overflow-y-auto"
             style="display: none;">
            <div class="px-2 sm:px-3 pt-2 pb-3 space-y-1">
                <!-- Mobile Search -->
                <div class="px-2 sm:px-3 py-2">
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg">search</span>
                        <input class="w-full rounded-full border border-slate-200 bg-slate-50 py-2 pl-10 pr-4 text-sm text-slate-800 placeholder-slate-400 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:placeholder-slate-500" placeholder="{{ __('dashboard.search_placeholder') }}" type="search"/>
                    </div>
                </div>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 sm:gap-3 px-2.5 sm:px-3 py-2 rounded-md text-sm sm:text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('dashboard') ? 'bg-slate-100 dark:bg-slate-700 text-primary dark:text-primary' : '' }}">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">dashboard</span>
                    <span class="flex-1">{{ __('dashboard.dashboard') }}</span>
                </a>
                
                @can('read pharmaceuticals')
                <a href="{{ route('pharmaceuticals.index') }}" class="flex items-center gap-2.5 sm:gap-3 px-2.5 sm:px-3 py-2 rounded-md text-sm sm:text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('pharmaceuticals.*') ? 'bg-slate-100 dark:bg-slate-700 text-primary dark:text-primary' : '' }}">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">medication</span>
                    <span class="flex-1">{{ __('pharmaceuticals.pharmaceuticals') }}</span>
                </a>
                @endcan
                
                @can('read pharmaceutical-categories')
                <a href="{{ route('pharmaceutical-categories.index') }}" class="flex items-center gap-2.5 sm:gap-3 px-2.5 sm:px-3 py-2 rounded-md text-sm sm:text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('pharmaceutical-categories.*') ? 'bg-slate-100 dark:bg-slate-700 text-primary dark:text-primary' : '' }}">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">category</span>
                    <span class="flex-1">{{ __('pharmaceuticals.pharmaceutical_categories') }}</span>
                </a>
                @endcan
                
                @can('read pharmacies')
                <a href="{{ route('pharmacies.index') }}" class="flex items-center gap-2.5 sm:gap-3 px-2.5 sm:px-3 py-2 rounded-md text-sm sm:text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('pharmacies.*') ? 'bg-slate-100 dark:bg-slate-700 text-primary dark:text-primary' : '' }}">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">local_pharmacy</span>
                    <span class="flex-1">{{ __('pharmacies.pharmacies') }}</span>
                </a>
                @endcan
                
                @can('read cities')
                <a href="{{ route('cities.index') }}" class="flex items-center gap-2.5 sm:gap-3 px-2.5 sm:px-3 py-2 rounded-md text-sm sm:text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('cities.*') ? 'bg-slate-100 dark:bg-slate-700 text-primary dark:text-primary' : '' }}">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">location_city</span>
                    <span class="flex-1">{{ __('cities.cities') }}</span>
                </a>
                @endcan
                
                @can('read blogs')
                <a href="{{ route('blogs.index') }}" class="flex items-center gap-2.5 sm:gap-3 px-2.5 sm:px-3 py-2 rounded-md text-sm sm:text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('blogs.*') ? 'bg-slate-100 dark:bg-slate-700 text-primary dark:text-primary' : '' }}">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">article</span>
                    <span class="flex-1">{{ __('blogs.blogs') }}</span>
                </a>
                @endcan
                
                @can('read blog-categories')
                <a href="{{ route('blog-categories.index') }}" class="flex items-center gap-2.5 sm:gap-3 px-2.5 sm:px-3 py-2 rounded-md text-sm sm:text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('blog-categories.*') ? 'bg-slate-100 dark:bg-slate-700 text-primary dark:text-primary' : '' }}">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">folder</span>
                    <span class="flex-1">{{ __('blogs.blog_categories') }}</span>
                </a>
                @endcan

                @if(auth()->check() && auth()->user()->hasRole('admin'))
                <div class="border-t border-slate-200 dark:border-slate-700 pt-2 mt-2">
                    <div class="px-2.5 sm:px-3 py-2 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        {{ __('dashboard.admin') }}
                    </div>
                    <a href="{{ route('users.index') }}" class="flex items-center gap-2.5 sm:gap-3 px-2.5 sm:px-3 py-2 rounded-md text-sm sm:text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('users.*') ? 'bg-slate-100 dark:bg-slate-700 text-primary dark:text-primary' : '' }}">
                        <span class="material-symbols-outlined text-xl sm:text-2xl">people</span>
                        <span class="flex-1">{{ __('dashboard.manage_users') }}</span>
                    </a>
                    <a href="{{ route('settings.index') }}" class="flex items-center gap-2.5 sm:gap-3 px-2.5 sm:px-3 py-2 rounded-md text-sm sm:text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors {{ request()->routeIs('settings.*') ? 'bg-slate-100 dark:bg-slate-700 text-primary dark:text-primary' : '' }}">
                        <span class="material-symbols-outlined text-xl sm:text-2xl">settings</span>
                        <span class="flex-1">{{ __('dashboard.manage_settings') }}</span>
                    </a>
                </div>
                @endif

                <div class="border-t border-slate-200 dark:border-slate-700 pt-3 mt-3">
      <!-- Theme Toggle in Mobile Menu -->
<button onclick="toggleTheme()" class="flex items-center gap-2.5 sm:gap-3 w-full text-left px-2.5 sm:px-3 py-2 rounded-md text-sm sm:text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors" type="button">
    <span class="material-symbols-outlined text-xl sm:text-2xl theme-icon-light">light_mode</span>
    <span class="material-symbols-outlined text-xl sm:text-2xl theme-icon-dark hidden">dark_mode</span>
    <span class="flex-1">{{ __('dashboard.toggle_theme') }}</span>
</button>
                    
                    <div class="px-2.5 sm:px-3 py-2 text-sm text-slate-700 dark:text-slate-300 border-t border-slate-200 dark:border-slate-700 mt-2 pt-2">
                        <div class="font-medium truncate">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ Auth::user()->email }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-2.5 sm:gap-3 w-full text-left px-2.5 sm:px-3 py-2 rounded-md text-sm sm:text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-primary dark:hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-xl sm:text-2xl">logout</span>
                            <span class="flex-1">{{ __('dashboard.logout') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endauth

    <!-- Main Content -->
    @if(auth()->check())
    <main class="min-h-screen">
        @if(session('status') || session('success'))
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <div class="mb-4 p-4 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 rounded">
                    {{ session('status') ?? session('success') }}
                </div>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <div class="mb-4 p-4 bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-300 rounded">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
        
        @yield('content')
    </main>
    @else
    <!-- Content for unauthenticated pages (login, register, etc.) -->
    @yield('content')
    @endif
    
    @stack('scripts')
    
    @auth
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @endauth

    <!-- Theme Toggle Script -->
    <script>
        // Enhanced theme management
        (function() {
            // Get stored theme or default to system preference
            const storedTheme = localStorage.getItem('theme');
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            const html = document.documentElement;
            
            if (storedTheme === 'dark' || (!storedTheme && systemPrefersDark)) {
                html.classList.add('dark');
                html.classList.remove('light');
                localStorage.setItem('theme', 'dark');
            } else {
                html.classList.remove('dark');
                html.classList.add('light');
                localStorage.setItem('theme', 'light');
            }
        })();
    
        // Enhanced theme toggle function
        function toggleTheme() {
            const html = document.documentElement;
            const isDark = html.classList.contains('dark');
            
            if (isDark) {
                html.classList.remove('dark');
                html.classList.add('light');
                localStorage.setItem('theme', 'light');
                updateThemeIcons('light');
            } else {
                html.classList.remove('light');
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                updateThemeIcons('dark');
            }
            
            // Dispatch event for other components to listen to
            window.dispatchEvent(new CustomEvent('themeChanged', {
                detail: { theme: isDark ? 'light' : 'dark' }
            }));
        }
    
        // Update all theme icons on the page
        function updateThemeIcons(theme) {
            const lightIcons = document.querySelectorAll('.theme-icon-light');
            const darkIcons = document.querySelectorAll('.theme-icon-dark');
            
            if (theme === 'light') {
                lightIcons.forEach(icon => icon.classList.add('hidden'));
                darkIcons.forEach(icon => icon.classList.remove('hidden'));
            } else {
                lightIcons.forEach(icon => icon.classList.remove('hidden'));
                darkIcons.forEach(icon => icon.classList.add('hidden'));
            }
        }
    
        // Initialize theme icons on page load
        document.addEventListener('DOMContentLoaded', function() {
            const isDark = document.documentElement.classList.contains('dark');
            updateThemeIcons(isDark ? 'dark' : 'light');
        });
    
        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
            if (!localStorage.getItem('theme')) {
                const html = document.documentElement;
                if (e.matches) {
                    html.classList.add('dark');
                    html.classList.remove('light');
                    updateThemeIcons('dark');
                } else {
                    html.classList.remove('dark');
                    html.classList.add('light');
                    updateThemeIcons('light');
                }
            }
        });
    </script>
</body>
</html>
