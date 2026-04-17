@php
    $status = strtolower($status);
@endphp

@if ($status === 'active')
    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-400">
        Active
    </span>

@elseif ($status === 'draft')
    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-500/10 dark:text-yellow-400">
        Draft
    </span>

@else
    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700 dark:bg-neutral-700 dark:text-gray-300">
        Completed
    </span>
@endif