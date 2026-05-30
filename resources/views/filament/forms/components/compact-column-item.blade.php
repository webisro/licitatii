<style>
    /* Ascundem antetul repeater-ului pentru a câștiga spațiu */
    .compact-column-repeater .fi-fo-repeater-item-header {
        display: none !important;
    }
    /* Reducem spațierea între elemente */
    .compact-column-repeater .fi-fo-repeater-item {
        margin-bottom: 0.35rem !important;
        padding: 0.15rem !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 0.5rem !important;
        box-shadow: none !important;
    }
    .compact-column-repeater .fi-fo-repeater-item-content {
        padding: 0 !important;
    }
</style>

@php
    $columnName = is_array($getState()) ? ($getState()['name'] ?? null) : $getState();
    $label = \App\Filament\Resources\LicitatieResource::getToggleableColumnOptions()[$columnName] ?? $columnName;
@endphp

<div class="flex items-center w-full px-3 py-1.5 bg-gray-50/50 dark:bg-gray-800/50">
    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">
        {{ $label }}
    </span>
</div>
