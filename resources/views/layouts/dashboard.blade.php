@extends('layouts.app')

@push('head')
    <!-- Fonts for Dashboard -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
@endpush

@push('styles')
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Override for dashboard pages */
        body {
            background-color: rgb(249 250 251);
        }
        .dark body {
            background-color: rgb(17 24 39);
        }
    </style>
@endpush

{{-- Default title - can be overridden by child pages --}}
@hasSection('title')
    {{-- Title is defined by child page --}}
@else
    @section('title', __('dashboard.dashboard') . ' - ' . __('dashboard.pharmacy_management'))
@endif

@section('content')
<div class="bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        @yield('content')
    </div>
</div>
@stack('dashboard-scripts')
@endsection
