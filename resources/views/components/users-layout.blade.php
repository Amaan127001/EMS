@props(['user'])

<tr class="hover:bg-gray-50 transition-colors" id="user-row-{{ $user->id }}">
    <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
        <img src="{{ !empty($user->profile_pic) ? asset('storage/' . $user->profile_pic) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random' }}"
            alt="{{ $user->name }}" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover">
    </td>
    <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
        <div class="text-xs sm:text-sm font-medium text-gray-900">
            {{ Str::limit($user->name, 25) }}</div>
        {{-- <div class="text-xs text-gray-500 md:hidden">
            {{ Str::limit($user->email, 25) }}</div> --}}
        @if ($user->is_admin)
            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">
                Admin
            </span>
        @endif
    </td>
    <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap hidden md:table-cell">
        <div class="text-xs sm:text-sm text-gray-900">{{ $user->email }}
        </div>
    </td>
    <td class="px-3 sm:px-6 py-3 sm:py-4 hidden lg:table-cell">
        <div class="text-xs sm:text-sm text-gray-900">
            @php
                $qualifications = $user->qualifications;
                $firstQual = $qualifications->first();
                $remainingCount = $qualifications->count() - 1;
            @endphp

            @if ($firstQual)
                <span
                    class="inline-flex items-center px-2 sm:px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    {{ Str::limit($firstQual->title, 15) }}
                </span>
                @if ($remainingCount > 0)
                    <span class="ml-1 text-gray-600 text-xs">+{{ $remainingCount }}</span>
                @endif
            @else
                <span class="text-gray-500 text-xs">No qualifications</span>
            @endif
        </div>
    </td>
    <td class="px-3 sm:px-6 py-3 sm:py-4 hidden lg:table-cell">
        <div class="text-xs sm:text-sm text-gray-900">
            @php
                $experiences = $user->experiences;
                $firstExp = $experiences->first();
                $remainingCount = $experiences->count() - 1;
            @endphp

            @if ($firstExp)
                <span
                    class="inline-flex items-center px-2 sm:px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    {{ Str::limit($firstExp->title, 15) }}
                </span>
                @if ($remainingCount > 0)
                    <span class="ml-1 text-gray-600 text-xs">+{{ $remainingCount }}</span>
                @endif
            @else
                <span class="text-gray-500 text-xs">No experiences</span>
            @endif
        </div>
    </td>
    <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-xs sm:text-sm">
        <div class="flex flex-col sm:flex-row gap-2">
            <a class="view-user-btn cursor-pointer inline-flex items-center justify-center px-2 sm:px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors text-xs sm:text-sm"
                data-user-id="{{ $user->id }}">
                <svg class="w-3 h-3 sm:w-4 sm:h-4 sm:mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                    </path>
                </svg>
                <span class="hidden sm:inline">View</span>
                <span class="sm:hidden">View</span>
            </a>
            <button onclick="deleteUser({{ $user->id }}, '{{ $user->name }}')"
                class="inline-flex cursor-pointer items-center justify-center px-2 sm:px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors text-xs sm:text-sm">
                <svg class="w-3 h-3 sm:w-4 sm:h-4 sm:mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                    </path>
                </svg>
                <span class="hidden sm:inline">Delete</span>
                <span class="sm:hidden">Delete</span>
            </button>
        </div>
    </td>
</tr>
