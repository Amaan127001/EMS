@props(['qual'])

<div class="relative group flex items-center justify-between bg-gray-50 rounded-lg p-3 hover:bg-gray-100 transition-colors"
    data-id="{{ $qual->id }}">
    <span class="qual-title-display text-gray-700">{{ $qual->title }}</span>
    <input type="text"
        class="qual-title-input hidden w-full border-b-2 border-blue-500 focus:outline-none bg-transparent"
        value="{{ $qual->title }}">
    <div class="flex items-center space-x-2">
        <button class="opacity-0 group-hover:opacity-100 transition-opacity edit-qual-btn" data-id="{{ $qual->id }}">
            <svg class="w-4 h-4 text-gray-600 hover:text-blue-600" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                </path>
            </svg>
        </button>
        <button class="hidden save-qual-btn" data-id="{{ $qual->id }}">
            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </button>
        <button class="opacity-0 group-hover:opacity-100 transition-opacity delete-qual-btn"
            data-id="{{ $qual->id }}">
            <svg class="w-4 h-4 text-red-600 hover:text-red-700" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                </path>
            </svg>
        </button>
    </div>
</div>
