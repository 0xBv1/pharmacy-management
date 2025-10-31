<div class="flex items-center space-x-2">
    @can('update pharmaceutical-categories')
    <a href="{{ route('pharmaceutical-categories.edit', $category) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400">
        {{ __('common.edit') }}
    </a>
    @endcan
    
    @can('delete pharmaceutical-categories')
    <form action="{{ route('pharmaceutical-categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('pharmaceuticals.confirm_delete') }}');">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400">
            {{ __('common.delete') }}
        </button>
    </form>
    @endcan
</div>

