<x-layout title="Admin Dashboard">

    <body>
        <div>
            <!-- Navbar -->
            <nav class="bg-white shadow-md sticky top-0 z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div
                        class="flex flex-col sm:flex-row justify-between items-center py-3 sm:py-0 sm:h-16 gap-3 sm:gap-0">
                        <div class="flex-shrink-0">
                            <h1 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-800">Admin Dashboard</h1>
                        </div>
                        <div class="flex flex-row items-center gap-2 sm:gap-4">
                            <p class="text-xs sm:text-sm lg:text-base p-1 sm:p-2">
                                Welcome, <b class="block sm:inline">{{ Auth::user()->name }}</b>
                            </p>
                            <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white font-medium px-3 py-2 sm:px-4 rounded-lg transition-colors duration-200 flex items-center space-x-1 sm:space-x-2 text-sm">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                        </path>
                                    </svg>
                                    <span class="hidden sm:inline">Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="min-h-screen bg-gradient-to-br from-gray-100 to-gray-200 py-4 sm:py-8 px-3 sm:px-4 lg:px-8">
                <div class="max-w-7xl mx-auto">
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8">
                        <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 text-xs sm:text-sm font-medium">Total Users</p>
                                    <p class="text-2xl sm:text-3xl font-bold text-gray-800 mt-1 sm:mt-2">
                                        {{ $users->total() }}</p>
                                </div>
                                <div class="bg-blue-100 p-2 sm:p-3 rounded-full">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-blue-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 text-xs sm:text-sm font-medium">Current Page</p>
                                    <p class="text-2xl sm:text-3xl font-bold text-gray-800 mt-1 sm:mt-2">
                                        {{ $users->currentPage() }} /
                                        {{ $users->lastPage() }}</p>
                                </div>
                                <div class="bg-green-100 p-2 sm:p-3 rounded-full">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-green-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 sm:col-span-2 lg:col-span-1">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 text-xs sm:text-sm font-medium">Showing</p>
                                    <p class="text-2xl sm:text-3xl font-bold text-gray-800 mt-1 sm:mt-2">
                                        {{ $users->count() }}</p>
                                </div>
                                <div class="bg-purple-100 p-2 sm:p-3 rounded-full">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-purple-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Search Bar -->
                    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 mb-4 sm:mb-6">
                        <form action="{{ route('admin.dashboard') }}" method="GET"
                            class="flex gap-2 sm:gap-4 flex-wrap">
                            <div class="flex-1 min-w-[200px] w-full sm:w-auto">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Search by name or email..."
                                    class="w-full px-3 py-2 sm:px-4 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none">
                            </div>
                            <div class="flex gap-2 w-full sm:w-auto">
                                <button type="submit"
                                    class="flex-1 sm:flex-none bg-blue-600 hover:bg-blue-700 text-white px-4 sm:px-6 py-2 rounded-lg transition-colors text-sm sm:text-base">
                                    Search
                                </button>
                                @if (request('search'))
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="flex-1 sm:flex-none text-center bg-gray-500 hover:bg-gray-600 text-white px-4 sm:px-6 py-2 rounded-lg transition-colors text-sm sm:text-base">
                                        Clear
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    <!-- Users Table -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[640px]">
                                <thead class="bg-gray-50 border-b border-gray-200">
                                    <tr>
                                        <th
                                            class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                            Profile</th>
                                        <th
                                            class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                            Name</th>
                                        <th
                                            class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider hidden md:table-cell">
                                            Email</th>
                                        <th
                                            class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider hidden lg:table-cell">
                                            Qualifications</th>
                                        <th
                                            class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider hidden lg:table-cell">
                                            Experiences</th>
                                        <th
                                            class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse($users as $user)
                                        <x-users-layout :$user />
                                    @empty
                                        <tr>
                                            <td colspan="6"
                                                class="px-3 sm:px-6 py-6 sm:py-8 text-center text-gray-500 text-sm">
                                                No users found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if ($users->hasPages())
                            <div class="px-3 sm:px-6 py-3 sm:py-4 border-t border-gray-200">
                                {{ $users->links() }}
                            </div>
                        @endif
                    </div>

                </div>
            </div>

            <!-- User Details Modal -->
            <div id="userModal"
                class="hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 backdrop-blur-sm bg-white/30">
                <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                    <div
                        class="p-4 sm:p-6 border-b border-gray-200 flex justify-between items-center sticky top-0 bg-white z-10">
                        <h3 class="text-xl sm:text-2xl font-bold text-gray-800">User Details</h3>
                        <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div id="modalContent" class="p-4 sm:p-6">
                        <!-- Content will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Toast Notification -->
            <div id="toast"
                class="fixed top-4 right-4 bg-green-500 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg shadow-lg hidden transition-opacity duration-300 z-50 text-sm sm:text-base">
                <span id="toast-message"></span>
            </div>
        </div>
    </body>

</x-layout>
