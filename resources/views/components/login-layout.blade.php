@props(['title', 'loginTitle', 'userLogin' => false])

<x-layout :title="$title">

    <body class="min-h-screen bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center px-4 py-8">

        <div class="w-full max-w-md">
            <!-- Login Card -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 sm:p-10">
                <!-- Header -->
                <div class="text-center mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $loginTitle }}</h1>
                </div>
                <!-- Login Form -->
                <form id="loginForm">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Address
                        </label>
                        <input type="email" id="email" name="email"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition bg-gray-50"
                            placeholder="Enter your email">
                        <span class="error-message text-red-500 text-xs mt-1 hidden" id="email-error"></span>
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Password
                        </label>
                        <input type="password" id="password" name="password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition bg-gray-50"
                            placeholder="Enter your password">
                        <span class="error-message text-red-500 text-xs mt-1 hidden" id="password-error"></span>
                    </div>

                    <!-- General Error Message -->
                    <div id="general-error"
                        class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-600 text-sm hidden"></div>

                    <!-- Login Button -->
                    <button type="submit" id="loginBtn"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg">
                        Login
                    </button>

                    @if ($userLogin)
                        <!-- Create Account Link -->
                        <div class="text-center mt-6">
                            <p class="text-sm text-gray-600">
                                Don't have account?
                                <a href="{{ route('register') }}"
                                    class="text-blue-600 hover:text-blue-700 font-semibold hover:underline">
                                    Create Account
                                </a>
                            </p>
                        </div>
                    @endif

                </form>
            </div>
        </div>
    </body>
</x-layout>
