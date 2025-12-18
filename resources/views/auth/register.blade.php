<x-layout title='Register'>

    <body class="bg-gradient-to-br from-purple-100 via-pink-50 to-blue-100 min-h-screen py-8 px-4">
        <div class="max-w-md md:max-w-xl mx-auto">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <!-- Header -->
                <h1 class="text-2xl font-bold text-gray-800 text-center mb-8">Employee Registration Form</h1>

                <!-- Display Validation Errors -->
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" enctype="multipart/form-data" id="registrationForm">
                    @csrf

                    <div class="flex flex-col-reverse md:justify-between md:flex-row">

                        <div class="flex min-w-full md:min-w-3/5 flex-col">
                            <!-- Full Name -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe"
                                    id="name"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                            </div>

                            <!-- Date of Birth -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                                <input type="date" name="dob" value="{{ old('dob') }}" id="dob"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                            </div>
                        </div>

                        <!-- Profile Picture Section -->
                        <div class="flex flex-col items-center mb-6 mr-2">
                            <div class="relative">
                                <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center overflow-hidden"
                                    id="profilePreview">
                                    <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd">
                                        </path>
                                    </svg>
                                    <img id="previewImage" class="w-full h-full object-cover hidden"
                                        alt="Profile Preview">
                                </div>
                            </div>
                            <label
                                class="mt-3 px-4 py-2 bg-blue-500 text-white text-sm font-medium rounded-lg cursor-pointer hover:bg-blue-600 transition-colors">
                                Upload Profile Pic
                                <input type="file" name="profile_pic" accept="image/*" class="hidden"
                                    id="profilePicInput">
                            </label>
                            <p class="text-xs text-gray-500 mt-1">JPG, PNG, GIF (max 2MB)</p>
                        </div>
                    </div>

                    <!-- Email Address -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="john@example.com"
                            id="email"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                    </div>

                    <!-- Password & Re-Password -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <input type="password" name="password" placeholder="Min 6 characters" required
                                id="pass"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Re-Password</label>
                            <input type="password" name="password_confirmation" placeholder="Confirm password" required
                                id="conpass"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                        </div>
                    </div>

                    <!-- Qualifications Section -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Add your Qualifications</label>
                        <div id="qualificationsContainer" class="space-y-3">
                            <div class="qualification-item">
                                <label class="block text-xs text-gray-600 mb-1">Qualification 1</label>
                                <input type="text" name="qualifications[]" value="{{ old('qualifications.0') }}"
                                    placeholder="e.g., Bachelor's Degree in Computer Science"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                            </div>
                        </div>
                        <button type="button" id="addQualification"
                            class="mt-3 text-blue-500 hover:text-blue-700 text-sm font-medium transition flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4">
                                </path>
                            </svg>
                            Add Qualification
                        </button>
                    </div>

                    <!-- Experiences Section -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Add your Experiences</label>
                        <div id="experiencesContainer" class="space-y-3">
                            <div class="experience-item">
                                <label class="block text-xs text-gray-600 mb-1">Experience 1</label>
                                <input type="text" name="experiences[]" value="{{ old('experiences.0') }}"
                                    placeholder="e.g., Software Developer at ABC Company"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                            </div>
                        </div>
                        <button type="button" id="addExperience"
                            class="mt-3 text-blue-500 hover:text-blue-700 text-sm font-medium transition flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4">
                                </path>
                            </svg>
                            Add Experience
                        </button>
                    </div>

                    <!-- Permanent Address -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Permanent Address</label>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">Line 1</label>
                                <input type="text" name="permanent_line1" value="{{ old('permanent_line1') }}"
                                    placeholder="Street Address" required id="per_l1"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">Line 2</label>
                                <input type="text" name="permanent_line2" value="{{ old('permanent_line2') }}"
                                    placeholder="Apartment, suite, etc." id="per_l2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">City</label>
                                    <input type="text" name="permanent_city" value="{{ old('permanent_city') }}"
                                        placeholder="City" required id="per_c"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">State</label>
                                    <select name="permanent_state" required id="per_s"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition bg-white">
                                        <option value="">Select State</option>
                                        <option value="Andhra Pradesh"
                                            {{ old('permanent_state') == 'Andhra Pradesh' ? 'selected' : '' }}>Andhra
                                            Pradesh</option>
                                        <option value="Arunachal Pradesh"
                                            {{ old('permanent_state') == 'Arunachal Pradesh' ? 'selected' : '' }}>
                                            Arunachal
                                            Pradesh</option>
                                        <option value="Assam"
                                            {{ old('permanent_state') == 'Assam' ? 'selected' : '' }}>
                                            Assam</option>
                                        <option value="Bihar"
                                            {{ old('permanent_state') == 'Bihar' ? 'selected' : '' }}>
                                            Bihar</option>
                                        <option value="Chhattisgarh"
                                            {{ old('permanent_state') == 'Chhattisgarh' ? 'selected' : '' }}>
                                            Chhattisgarh
                                        </option>
                                        <option value="Goa"
                                            {{ old('permanent_state') == 'Goa' ? 'selected' : '' }}>Goa
                                        </option>
                                        <option value="Gujarat"
                                            {{ old('permanent_state') == 'Gujarat' ? 'selected' : '' }}>Gujarat
                                        </option>
                                        <option value="Haryana"
                                            {{ old('permanent_state') == 'Haryana' ? 'selected' : '' }}>Haryana
                                        </option>
                                        <option value="Himachal Pradesh"
                                            {{ old('permanent_state') == 'Himachal Pradesh' ? 'selected' : '' }}>
                                            Himachal
                                            Pradesh</option>
                                        <option value="Jharkhand"
                                            {{ old('permanent_state') == 'Jharkhand' ? 'selected' : '' }}>Jharkhand
                                        </option>
                                        <option value="Karnataka"
                                            {{ old('permanent_state') == 'Karnataka' ? 'selected' : '' }}>Karnataka
                                        </option>
                                        <option value="Kerala"
                                            {{ old('permanent_state') == 'Kerala' ? 'selected' : '' }}>
                                            Kerala</option>
                                        <option value="Madhya Pradesh"
                                            {{ old('permanent_state') == 'Madhya Pradesh' ? 'selected' : '' }}>Madhya
                                            Pradesh</option>
                                        <option value="Maharashtra"
                                            {{ old('permanent_state') == 'Maharashtra' ? 'selected' : '' }}>Maharashtra
                                        </option>
                                        <option value="Manipur"
                                            {{ old('permanent_state') == 'Manipur' ? 'selected' : '' }}>Manipur
                                        </option>
                                        <option value="Meghalaya"
                                            {{ old('permanent_state') == 'Meghalaya' ? 'selected' : '' }}>Meghalaya
                                        </option>
                                        <option value="Mizoram"
                                            {{ old('permanent_state') == 'Mizoram' ? 'selected' : '' }}>Mizoram
                                        </option>
                                        <option value="Nagaland"
                                            {{ old('permanent_state') == 'Nagaland' ? 'selected' : '' }}>Nagaland
                                        </option>
                                        <option value="Odisha"
                                            {{ old('permanent_state') == 'Odisha' ? 'selected' : '' }}>
                                            Odisha</option>
                                        <option value="Punjab"
                                            {{ old('permanent_state') == 'Punjab' ? 'selected' : '' }}>
                                            Punjab</option>
                                        <option value="Rajasthan"
                                            {{ old('permanent_state') == 'Rajasthan' ? 'selected' : '' }}>Rajasthan
                                        </option>
                                        <option value="Sikkim"
                                            {{ old('permanent_state') == 'Sikkim' ? 'selected' : '' }}>
                                            Sikkim</option>
                                        <option value="Tamil Nadu"
                                            {{ old('permanent_state') == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu
                                        </option>
                                        <option value="Telangana"
                                            {{ old('permanent_state') == 'Telangana' ? 'selected' : '' }}>Telangana
                                        </option>
                                        <option value="Tripura"
                                            {{ old('permanent_state') == 'Tripura' ? 'selected' : '' }}>Tripura
                                        </option>
                                        <option value="Uttar Pradesh"
                                            {{ old('permanent_state') == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar
                                            Pradesh
                                        </option>
                                        <option value="Uttarakhand"
                                            {{ old('permanent_state') == 'Uttarakhand' ? 'selected' : '' }}>Uttarakhand
                                        </option>
                                        <option value="West Bengal"
                                            {{ old('permanent_state') == 'West Bengal' ? 'selected' : '' }}>West Bengal
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Current Address -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Current Address</label>
                        <div class="mb-3">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="sameAsPermAddress"
                                    class="form-checkbox h-4 w-4 text-blue-500 rounded">
                                <span class="ml-2 text-sm text-gray-600">Same as Permanent Address</span>
                            </label>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">Line 1</label>
                                <input type="text" name="current_line1" value="{{ old('current_line1') }}"
                                    placeholder="Street Address" required id="cur_l1"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">Line 2</label>
                                <input type="text" name="current_line2" value="{{ old('current_line2') }}"
                                    placeholder="Apartment, suite, etc." id="cur_l2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">City</label>
                                    <input type="text" name="current_city" value="{{ old('current_city') }}"
                                        placeholder="City" required id="cur_c"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">State</label>
                                    <select name="current_state" required id="cur_s"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition bg-white">
                                        <option value="">Select State</option>
                                        <option value="Andhra Pradesh"
                                            {{ old('current_state') == 'Andhra Pradesh' ? 'selected' : '' }}>Andhra
                                            Pradesh
                                        </option>
                                        <option value="Arunachal Pradesh"
                                            {{ old('current_state') == 'Arunachal Pradesh' ? 'selected' : '' }}>
                                            Arunachal
                                            Pradesh</option>
                                        <option value="Assam"
                                            {{ old('current_state') == 'Assam' ? 'selected' : '' }}>
                                            Assam</option>
                                        <option value="Bihar"
                                            {{ old('current_state') == 'Bihar' ? 'selected' : '' }}>
                                            Bihar</option>
                                        <option value="Chhattisgarh"
                                            {{ old('current_state') == 'Chhattisgarh' ? 'selected' : '' }}>Chhattisgarh
                                        </option>
                                        <option value="Goa" {{ old('current_state') == 'Goa' ? 'selected' : '' }}>
                                            Goa
                                        </option>
                                        <option value="Gujarat"
                                            {{ old('current_state') == 'Gujarat' ? 'selected' : '' }}>
                                            Gujarat</option>
                                        <option value="Haryana"
                                            {{ old('current_state') == 'Haryana' ? 'selected' : '' }}>
                                            Haryana</option>
                                        <option value="Himachal Pradesh"
                                            {{ old('current_state') == 'Himachal Pradesh' ? 'selected' : '' }}>Himachal
                                            Pradesh</option>
                                        <option value="Jharkhand"
                                            {{ old('current_state') == 'Jharkhand' ? 'selected' : '' }}>Jharkhand
                                        </option>
                                        <option value="Karnataka"
                                            {{ old('current_state') == 'Karnataka' ? 'selected' : '' }}>Karnataka
                                        </option>
                                        <option value="Kerala"
                                            {{ old('current_state') == 'Kerala' ? 'selected' : '' }}>
                                            Kerala</option>
                                        <option value="Madhya Pradesh"
                                            {{ old('current_state') == 'Madhya Pradesh' ? 'selected' : '' }}>Madhya
                                            Pradesh
                                        </option>
                                        <option value="Maharashtra"
                                            {{ old('current_state') == 'Maharashtra' ? 'selected' : '' }}>Maharashtra
                                        </option>
                                        <option value="Manipur"
                                            {{ old('current_state') == 'Manipur' ? 'selected' : '' }}>
                                            Manipur</option>
                                        <option value="Meghalaya"
                                            {{ old('current_state') == 'Meghalaya' ? 'selected' : '' }}>Meghalaya
                                        </option>
                                        <option value="Mizoram"
                                            {{ old('current_state') == 'Mizoram' ? 'selected' : '' }}>
                                            Mizoram</option>
                                        <option value="Nagaland"
                                            {{ old('current_state') == 'Nagaland' ? 'selected' : '' }}>Nagaland
                                        </option>
                                        <option value="Odisha"
                                            {{ old('current_state') == 'Odisha' ? 'selected' : '' }}>
                                            Odisha</option>
                                        <option value="Punjab"
                                            {{ old('current_state') == 'Punjab' ? 'selected' : '' }}>
                                            Punjab</option>
                                        <option value="Rajasthan"
                                            {{ old('current_state') == 'Rajasthan' ? 'selected' : '' }}>Rajasthan
                                        </option>
                                        <option value="Sikkim"
                                            {{ old('current_state') == 'Sikkim' ? 'selected' : '' }}>
                                            Sikkim</option>
                                        <option value="Tamil Nadu"
                                            {{ old('current_state') == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu
                                        </option>
                                        <option value="Telangana"
                                            {{ old('current_state') == 'Telangana' ? 'selected' : '' }}>Telangana
                                        </option>
                                        <option value="Tripura"
                                            {{ old('current_state') == 'Tripura' ? 'selected' : '' }}>
                                            Tripura</option>
                                        <option value="Uttar Pradesh"
                                            {{ old('current_state') == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar
                                            Pradesh
                                        </option>
                                        <option value="Uttarakhand"
                                            {{ old('current_state') == 'Uttarakhand' ? 'selected' : '' }}>Uttarakhand
                                        </option>
                                        <option value="West Bengal"
                                            {{ old('current_state') == 'West Bengal' ? 'selected' : '' }}>West Bengal
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="reg-btn"
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 rounded-lg transition-colors shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-transform">
                        Sign Up
                    </button>
                    <div class="text-center mt-6">
                        <p class="text-sm text-gray-600">
                            Already have account?
                            <a href="{{ route('login') }}"
                                class="text-blue-600 hover:text-blue-700 font-semibold hover:underline">
                                Login Account
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
        <div id="toast"
            class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg hidden transition-opacity duration-300 z-50">
            <span id="toast-message"></span>
        </div>
    </body>
</x-layout>