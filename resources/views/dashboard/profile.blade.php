<x-layout title="User Dashboard">

    <body>
        <div>
            <!-- Navbar -->
            <nav class="bg-white shadow-md sticky top-0 z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16">
                        <div class="flex-shrink-0">
                            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Employee Profile</h1>
                        </div>
                        <div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white font-medium px-4 py-2 rounded-lg transition-colors duration-200 flex items-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                        </path>
                                    </svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>
            <div class="min-h-screen bg-gradient-to-br from-gray-100 to-gray-200 py-8 px-4 sm:px-6 lg:px-8">
                <div class="max-w-4xl mx-auto">
                    <!-- Success Toast -->
                    {{-- @if (session('success'))
                    <div class="toast toast-top toast-center">
                        <div class="alert alert-success animate-fade-out">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current"
                                fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                    @endif --}}

                    <!-- Profile Card -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8 mb-6">
                        <div class="flex flex-col items-center" data-user-id="{{ $user->id }}">
                            <!-- Profile Picture -->
                            <div class="relative group mb-4">
                                <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-gray-200 shadow-lg">
                                    <img id="profile-pic-img"
                                        src="{{ $user->profile_pic ? asset('storage/' . $user->profile_pic) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&size=128' }}"
                                        alt="Profile Picture" class="w-full h-full object-cover">
                                </div>
                                <button
                                    class="absolute bottom-0 right-0 bg-white rounded-full p-2 shadow-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 edit-trigger"
                                    data-field="profile_pic">
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg>
                                </button>
                                <input type="file" id="profile-pic-input" class="hidden" accept="image/*">
                            </div>

                            <!-- Name -->
                            <div class="relative group mb-2 w-full max-w-xs text-center">
                                <h2 id="name-display"
                                    class="text-2xl sm:text-3xl font-bold text-gray-800 cursor-pointer">
                                    {{ $user->name }}</h2>
                                <input type="text" id="name-input"
                                    class="hidden text-2xl sm:text-3xl font-bold text-gray-800 text-center w-full border-b-2 border-blue-500 focus:outline-none"
                                    value="{{ $user->name }}">
                                <button
                                    class="absolute top-0 right-0 opacity-0 group-hover:opacity-100 transition-opacity duration-200 edit-icon edit-trigger"
                                    data-field="name">
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg>
                                </button>
                                <button class="hidden absolute top-0 right-0 save-icon save-trigger" data-field="name">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Email (Non-editable) -->
                            <p class="text-gray-600 mb-2">{{ $user->email }}</p>

                            <!-- DOB -->
                            <div class="relative group">
                                <p id="dob-display" class="text-gray-600 cursor-pointer">DOB -
                                    {{ $user->dob ? \Carbon\Carbon::parse($user->dob)->format('d M Y') : 'Not set' }}
                                </p>
                                <input type="date" id="dob-input"
                                    class="hidden text-gray-600 border-b-2 border-blue-500 focus:outline-none"
                                    value="{{ $user->dob }}">
                                <button
                                    class="absolute top-0 -right-6 opacity-0 group-hover:opacity-100 transition-opacity duration-200 edit-icon edit-trigger"
                                    data-field="dob">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg>
                                </button>
                                <button class="hidden absolute top-0 -right-6 save-icon save-trigger" data-field="dob">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Qualifications and Experiences -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8 mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Qualifications -->
                            <div>
                                <h3 class="text-xl font-bold text-gray-800 mb-4">Qualifications</h3>
                                <div id="qualifications-list" class="space-y-3">
                                    @forelse($user->qualifications as $qual)
                                        <x-qual-layout :$qual />
                                    @empty
                                        <p class="text-gray-500 text-sm">No qualifications added yet.</p>
                                    @endforelse
                                </div>
                                <button id="add-qualification-btn"
                                    class="mt-4 text-blue-600 hover:text-blue-700 font-medium text-sm flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Qualification
                                </button>
                            </div>

                            <!-- Experiences -->
                            <div>
                                <h3 class="text-xl font-bold text-gray-800 mb-4">Experiences</h3>
                                <div id="experiences-list" class="space-y-3">
                                    @forelse($user->experiences as $exp)
                                        <x-exp-layout :$exp />
                                    @empty
                                        <p class="text-gray-500 text-sm">No experiences added yet.</p>
                                    @endforelse
                                </div>
                                <button id="add-experience-btn"
                                    class="mt-4 text-blue-600 hover:text-blue-700 font-medium text-sm flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Experience
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Addresses -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8" data-user-id="{{ $user->id }}">
                            <!-- Current Address -->
                            <div>
                                <h3 class="text-xl font-bold text-gray-800 mb-4">Current Address</h3>
                                <div class="space-y-3">
                                    <div class="relative group">
                                        <p id="current-line1-display" class="text-gray-700 cursor-pointer">
                                            {{ $user->currentAdd->line1 ?? 'Not set' }}</p>
                                        <input type="text" id="current-line1-input"
                                            class="hidden w-full border-b-2 border-blue-500 focus:outline-none"
                                            value="{{ $user->currentAdd->line1 ?? '' }}">
                                        <button
                                            class="absolute top-0 -right-6 opacity-0 group-hover:opacity-100 transition-opacity edit-icon edit-trigger"
                                            data-field="current-line1">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg>
                                        </button>
                                        <button class="hidden absolute top-0 -right-6 save-icon save-trigger"
                                            data-field="current-line1">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="relative group">
                                        <p id="current-line2-display" class="text-gray-700 cursor-pointer">
                                            {{ $user->currentAdd->line2 ?? 'Not set' }}</p>
                                        <input type="text" id="current-line2-input"
                                            class="hidden w-full border-b-2 border-blue-500 focus:outline-none"
                                            value="{{ $user->currentAdd->line2 ?? '' }}">
                                        <button
                                            class="absolute top-0 -right-6 opacity-0 group-hover:opacity-100 transition-opacity edit-icon edit-trigger"
                                            data-field="current-line2">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg>
                                        </button>
                                        <button class="hidden absolute top-0 -right-6 save-icon save-trigger"
                                            data-field="current-line2">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="relative group">
                                        <p id="current-city-display" class="text-gray-700 cursor-pointer">
                                            {{ $user->currentAdd->city ?? 'Not set' }}</p>
                                        <input type="text" id="current-city-input"
                                            class="hidden w-full border-b-2 border-blue-500 focus:outline-none"
                                            value="{{ $user->currentAdd->city ?? '' }}">
                                        <button
                                            class="absolute top-0 -right-6 opacity-0 group-hover:opacity-100 transition-opacity edit-icon edit-trigger"
                                            data-field="current-city">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg>
                                        </button>
                                        <button class="hidden absolute top-0 -right-6 save-icon save-trigger"
                                            data-field="current-city">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="relative group">
                                        <p id="current-state-display" class="text-gray-700 cursor-pointer">
                                            {{ $user->currentAdd->state ?? 'Not set' }}</p>
                                        <select id="current-state-input"
                                            class="hidden w-full px-2 py-1 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none bg-white">
                                            <option value="">Select State</option>
                                            <option value="Andhra Pradesh"
                                                {{ ($user->currentAdd->state ?? '') == 'Andhra Pradesh' ? 'selected' : '' }}>
                                                Andhra Pradesh</option>
                                            <option value="Arunachal Pradesh"
                                                {{ ($user->currentAdd->state ?? '') == 'Arunachal Pradesh' ? 'selected' : '' }}>
                                                Arunachal Pradesh</option>
                                            <option value="Assam"
                                                {{ ($user->currentAdd->state ?? '') == 'Assam' ? 'selected' : '' }}>
                                                Assam
                                            </option>
                                            <option value="Bihar"
                                                {{ ($user->currentAdd->state ?? '') == 'Bihar' ? 'selected' : '' }}>
                                                Bihar
                                            </option>
                                            <option value="Chhattisgarh"
                                                {{ ($user->currentAdd->state ?? '') == 'Chhattisgarh' ? 'selected' : '' }}>
                                                Chhattisgarh</option>
                                            <option value="Goa"
                                                {{ ($user->currentAdd->state ?? '') == 'Goa' ? 'selected' : '' }}>Goa
                                            </option>
                                            <option value="Gujarat"
                                                {{ ($user->currentAdd->state ?? '') == 'Gujarat' ? 'selected' : '' }}>
                                                Gujarat
                                            </option>
                                            <option value="Haryana"
                                                {{ ($user->currentAdd->state ?? '') == 'Haryana' ? 'selected' : '' }}>
                                                Haryana
                                            </option>
                                            <option value="Himachal Pradesh"
                                                {{ ($user->currentAdd->state ?? '') == 'Himachal Pradesh' ? 'selected' : '' }}>
                                                Himachal Pradesh</option>
                                            <option value="Jharkhand"
                                                {{ ($user->currentAdd->state ?? '') == 'Jharkhand' ? 'selected' : '' }}>
                                                Jharkhand</option>
                                            <option value="Karnataka"
                                                {{ ($user->currentAdd->state ?? '') == 'Karnataka' ? 'selected' : '' }}>
                                                Karnataka</option>
                                            <option value="Kerala"
                                                {{ ($user->currentAdd->state ?? '') == 'Kerala' ? 'selected' : '' }}>
                                                Kerala
                                            </option>
                                            <option value="Madhya Pradesh"
                                                {{ ($user->currentAdd->state ?? '') == 'Madhya Pradesh' ? 'selected' : '' }}>
                                                Madhya Pradesh</option>
                                            <option value="Maharashtra"
                                                {{ ($user->currentAdd->state ?? '') == 'Maharashtra' ? 'selected' : '' }}>
                                                Maharashtra</option>
                                            <option value="Manipur"
                                                {{ ($user->currentAdd->state ?? '') == 'Manipur' ? 'selected' : '' }}>
                                                Manipur
                                            </option>
                                            <option value="Meghalaya"
                                                {{ ($user->currentAdd->state ?? '') == 'Meghalaya' ? 'selected' : '' }}>
                                                Meghalaya</option>
                                            <option value="Mizoram"
                                                {{ ($user->currentAdd->state ?? '') == 'Mizoram' ? 'selected' : '' }}>
                                                Mizoram
                                            </option>
                                            <option value="Nagaland"
                                                {{ ($user->currentAdd->state ?? '') == 'Nagaland' ? 'selected' : '' }}>
                                                Nagaland
                                            </option>
                                            <option value="Odisha"
                                                {{ ($user->currentAdd->state ?? '') == 'Odisha' ? 'selected' : '' }}>
                                                Odisha
                                            </option>
                                            <option value="Punjab"
                                                {{ ($user->currentAdd->state ?? '') == 'Punjab' ? 'selected' : '' }}>
                                                Punjab
                                            </option>
                                            <option value="Rajasthan"
                                                {{ ($user->currentAdd->state ?? '') == 'Rajasthan' ? 'selected' : '' }}>
                                                Rajasthan</option>
                                            <option value="Sikkim"
                                                {{ ($user->currentAdd->state ?? '') == 'Sikkim' ? 'selected' : '' }}>
                                                Sikkim
                                            </option>
                                            <option value="Tamil Nadu"
                                                {{ ($user->currentAdd->state ?? '') == 'Tamil Nadu' ? 'selected' : '' }}>
                                                Tamil
                                                Nadu</option>
                                            <option value="Telangana"
                                                {{ ($user->currentAdd->state ?? '') == 'Telangana' ? 'selected' : '' }}>
                                                Telangana</option>
                                            <option value="Tripura"
                                                {{ ($user->currentAdd->state ?? '') == 'Tripura' ? 'selected' : '' }}>
                                                Tripura
                                            </option>
                                            <option value="Uttar Pradesh"
                                                {{ ($user->currentAdd->state ?? '') == 'Uttar Pradesh' ? 'selected' : '' }}>
                                                Uttar Pradesh</option>
                                            <option value="Uttarakhand"
                                                {{ ($user->currentAdd->state ?? '') == 'Uttarakhand' ? 'selected' : '' }}>
                                                Uttarakhand</option>
                                            <option value="West Bengal"
                                                {{ ($user->currentAdd->state ?? '') == 'West Bengal' ? 'selected' : '' }}>
                                                West
                                                Bengal</option>
                                        </select>
                                        <button
                                            class="absolute top-0 -right-6 opacity-0 group-hover:opacity-100 transition-opacity edit-icon edit-trigger"
                                            data-field="current-state">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg>
                                        </button>
                                        <button class="hidden absolute top-0 -right-6 save-icon save-trigger"
                                            data-field="current-state">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Permanent Address -->
                            <div>
                                <h3 class="text-xl font-bold text-gray-800 mb-4">Permanent Address</h3>
                                <div class="space-y-3">
                                    <div class="relative group">
                                        <p id="permanent-line1-display" class="text-gray-700 cursor-pointer">
                                            {{ $user->permanentAdd->line1 ?? 'Not set' }}</p>
                                        <input type="text" id="permanent-line1-input"
                                            class="hidden w-full border-b-2 border-blue-500 focus:outline-none"
                                            value="{{ $user->permanentAdd->line1 ?? '' }}">
                                        <button
                                            class="absolute top-0 -right-6 opacity-0 group-hover:opacity-100 transition-opacity edit-icon edit-trigger"
                                            data-field="permanent-line1">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg>
                                        </button>
                                        <button class="hidden absolute top-0 -right-6 save-icon save-trigger"
                                            data-field="permanent-line1">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="relative group">
                                        <p id="permanent-line2-display" class="text-gray-700 cursor-pointer">
                                            {{ $user->permanentAdd->line2 ?? 'Not set' }}</p>
                                        <input type="text" id="permanent-line2-input"
                                            class="hidden w-full border-b-2 border-blue-500 focus:outline-none"
                                            value="{{ $user->permanentAdd->line2 ?? '' }}">
                                        <button
                                            class="absolute top-0 -right-6 opacity-0 group-hover:opacity-100 transition-opacity edit-icon edit-trigger"
                                            data-field="permanent-line2">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg>
                                        </button>
                                        <button class="hidden absolute top-0 -right-6 save-icon save-trigger"
                                            data-field="permanent-line2">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="relative group">
                                        <p id="permanent-city-display" class="text-gray-700 cursor-pointer">
                                            {{ $user->permanentAdd->city ?? 'Not set' }}</p>
                                        <input type="text" id="permanent-city-input"
                                            class="hidden w-full border-b-2 border-blue-500 focus:outline-none"
                                            value="{{ $user->permanentAdd->city ?? '' }}">
                                        <button
                                            class="absolute top-0 -right-6 opacity-0 group-hover:opacity-100 transition-opacity edit-icon edit-trigger"
                                            data-field="permanent-city">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg>
                                        </button>
                                        <button class="hidden absolute top-0 -right-6 save-icon save-trigger"
                                            data-field="permanent-city">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="relative group">
                                        <p id="permanent-state-display" class="text-gray-700 cursor-pointer">
                                            {{ $user->permanentAdd->state ?? 'Not set' }}</p>
                                        <select id="permanent-state-input"
                                            class="hidden w-full px-2 py-1 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none bg-white">
                                            <option value="">Select State</option>
                                            <option value="Andhra Pradesh"
                                                {{ ($user->permanentAdd->state ?? '') == 'Andhra Pradesh' ? 'selected' : '' }}>
                                                Andhra Pradesh</option>
                                            <option value="Arunachal Pradesh"
                                                {{ ($user->permanentAdd->state ?? '') == 'Arunachal Pradesh' ? 'selected' : '' }}>
                                                Arunachal Pradesh</option>
                                            <option value="Assam"
                                                {{ ($user->permanentAdd->state ?? '') == 'Assam' ? 'selected' : '' }}>
                                                Assam
                                            </option>
                                            <option value="Bihar"
                                                {{ ($user->permanentAdd->state ?? '') == 'Bihar' ? 'selected' : '' }}>
                                                Bihar
                                            </option>
                                            <option value="Chhattisgarh"
                                                {{ ($user->permanentAdd->state ?? '') == 'Chhattisgarh' ? 'selected' : '' }}>
                                                Chhattisgarh</option>
                                            <option value="Goa"
                                                {{ ($user->permanentAdd->state ?? '') == 'Goa' ? 'selected' : '' }}>Goa
                                            </option>
                                            <option value="Gujarat"
                                                {{ ($user->permanentAdd->state ?? '') == 'Gujarat' ? 'selected' : '' }}>
                                                Gujarat
                                            </option>
                                            <option value="Haryana"
                                                {{ ($user->permanentAdd->state ?? '') == 'Haryana' ? 'selected' : '' }}>
                                                Haryana
                                            </option>
                                            <option value="Himachal Pradesh"
                                                {{ ($user->permanentAdd->state ?? '') == 'Himachal Pradesh' ? 'selected' : '' }}>
                                                Himachal Pradesh</option>
                                            <option value="Jharkhand"
                                                {{ ($user->permanentAdd->state ?? '') == 'Jharkhand' ? 'selected' : '' }}>
                                                Jharkhand</option>
                                            <option value="Karnataka"
                                                {{ ($user->permanentAdd->state ?? '') == 'Karnataka' ? 'selected' : '' }}>
                                                Karnataka</option>
                                            <option value="Kerala"
                                                {{ ($user->permanentAdd->state ?? '') == 'Kerala' ? 'selected' : '' }}>
                                                Kerala
                                            </option>
                                            <option value="Madhya Pradesh"
                                                {{ ($user->permanentAdd->state ?? '') == 'Madhya Pradesh' ? 'selected' : '' }}>
                                                Madhya Pradesh</option>
                                            <option value="Maharashtra"
                                                {{ ($user->permanentAdd->state ?? '') == 'Maharashtra' ? 'selected' : '' }}>
                                                Maharashtra</option>
                                            <option value="Manipur"
                                                {{ ($user->permanentAdd->state ?? '') == 'Manipur' ? 'selected' : '' }}>
                                                Manipur
                                            </option>
                                            <option value="Meghalaya"
                                                {{ ($user->permanentAdd->state ?? '') == 'Meghalaya' ? 'selected' : '' }}>
                                                Meghalaya</option>
                                            <option value="Mizoram"
                                                {{ ($user->permanentAdd->state ?? '') == 'Mizoram' ? 'selected' : '' }}>
                                                Mizoram
                                            </option>
                                            <option value="Nagaland"
                                                {{ ($user->permanentAdd->state ?? '') == 'Nagaland' ? 'selected' : '' }}>
                                                Nagaland</option>
                                            <option value="Odisha"
                                                {{ ($user->permanentAdd->state ?? '') == 'Odisha' ? 'selected' : '' }}>
                                                Odisha
                                            </option>
                                            <option value="Punjab"
                                                {{ ($user->permanentAdd->state ?? '') == 'Punjab' ? 'selected' : '' }}>
                                                Punjab
                                            </option>
                                            <option value="Rajasthan"
                                                {{ ($user->permanentAdd->state ?? '') == 'Rajasthan' ? 'selected' : '' }}>
                                                Rajasthan</option>
                                            <option value="Sikkim"
                                                {{ ($user->permanentAdd->state ?? '') == 'Sikkim' ? 'selected' : '' }}>
                                                Sikkim
                                            </option>
                                            <option value="Tamil Nadu"
                                                {{ ($user->permanentAdd->state ?? '') == 'Tamil Nadu' ? 'selected' : '' }}>
                                                Tamil Nadu</option>
                                            <option value="Telangana"
                                                {{ ($user->permanentAdd->state ?? '') == 'Telangana' ? 'selected' : '' }}>
                                                Telangana</option>
                                            <option value="Tripura"
                                                {{ ($user->permanentAdd->state ?? '') == 'Tripura' ? 'selected' : '' }}>
                                                Tripura
                                            </option>
                                            <option value="Uttar Pradesh"
                                                {{ ($user->permanentAdd->state ?? '') == 'Uttar Pradesh' ? 'selected' : '' }}>
                                                Uttar Pradesh</option>
                                            <option value="Uttarakhand"
                                                {{ ($user->permanentAdd->state ?? '') == 'Uttarakhand' ? 'selected' : '' }}>
                                                Uttarakhand</option>
                                            <option value="West Bengal"
                                                {{ ($user->permanentAdd->state ?? '') == 'West Bengal' ? 'selected' : '' }}>
                                                West Bengal</option>
                                        </select>
                                        <button
                                            class="absolute top-0 -right-6 opacity-0 group-hover:opacity-100 transition-opacity edit-icon edit-trigger"
                                            data-field="permanent-state">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg>
                                        </button>
                                        <button class="hidden absolute top-0 -right-6 save-icon save-trigger"
                                            data-field="permanent-state">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toast Notification -->
            <div id="toast"
                class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg hidden transition-opacity duration-300 z-50">
                <span id="toast-message"></span>
            </div>
        </div>
    </body>
</x-layout>
