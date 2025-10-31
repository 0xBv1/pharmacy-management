@extends('layouts.dashboard')

@section('title', __('cities.cities'))

@section('content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('cities.cities') }}</h1>
        @can('create cities')
        <a href="{{ route('cities.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            {{ __('cities.add_city') }}
        </a>
        @endcan
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
        <div class="p-6">
            <table id="citiesTable" class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" style="width:100%">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('cities.name') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('cities.created_at') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('cities.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTables CDN -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
    const locale = '{{ app()->getLocale() }}';
    
    const table = $('#citiesTable').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: '{{ route("cities.data") }}',
            data: { locale: locale }
        },
        columns: [
            { data: 'name', name: 'name' },
            { data: 'created_at', name: 'created_at' },
            { 
                data: 'actions', 
                name: 'actions',
                orderable: false,
                searchable: false
            }
        ],
        language: {
            @if(app()->getLocale() === 'ar')
            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json'
            @endif
        },
        order: [[1, 'desc']],
        pageLength: 10,
        responsive: true
    });
    
    // Refresh table on theme change
    window.addEventListener('themeChanged', function() {
        table.draw(false);
    });
});
</script>
@endsection

