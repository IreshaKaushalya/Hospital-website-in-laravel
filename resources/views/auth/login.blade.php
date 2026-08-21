<x-guest-layout>
    <div class="min-h-screen bg-slate-100 flex flex-col justify-center py-12 sm:px-6 lg:px-8" style="font-family: 'Plus Jakarta Sans', sans-serif;">
        
        <!-- Top Navigation -->
        <div class="sm:mx-auto sm:w-full sm:max-w-4xl px-4 mb-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-emerald-600 transition duration-150">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back to Home
            </a>
            <a href="{{ url('/') }}" class="text-xl font-bold text-slate-800">
                One<span class="text-emerald-500">-Health</span>
            </a>
        </div>

        <div class="sm:mx-auto sm:w-full sm:max-w-4xl px-4">
            <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-slate-200 grid grid-cols-1 md:grid-cols-12">
                
                <!-- Left Sidebar -->
                <div class="md:col-span-5 bg-slate-900 p-8 text-white flex flex-col justify-between">
                    <div>
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-10 h-10 rounded-lg bg-emerald-500 flex items-center justify-center text-white font-bold text-lg">
                                <i class="fa-solid fa-hospital"></i>
                            </div>
                            <span class="text-xl font-bold">One-Health</span>
                        </div>

                        <h2 class="text-xl font-bold mb-3">Patient Portal</h2>
                        <p class="text-slate-300 text-sm leading-relaxed mb-6">
                            Sign in to manage your appointments, view doctor prescriptions, and keep track of your healthcare.
                        </p>

                        <div class="space-y-3 text-sm text-slate-300">
                            <div class="flex items-center space-x-3">
                                <i class="fa-solid fa-check text-emerald-400"></i>
                                <span>Doctor appointment scheduling</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <i class="fa-solid fa-check text-emerald-400"></i>
                                <span>Digital prescriptions</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <i class="fa-solid fa-check text-emerald-400"></i>
                                <span>Direct medical support</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 mt-6 border-t border-slate-800 text-xs text-slate-400">
                        <p>Hospital Hotline: +94 025 224 7302</p>
                    </div>
                </div>

                <!-- Right Form: Login Credentials -->
                <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-slate-800">Welcome Back</h1>
                        <p class="text-sm text-slate-500 mt-1">Please enter your email and password to log in.</p>
                    </div>

                    <!-- Session Status Alert -->
                    @if (session('status'))
                        <div class="mb-5 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- Validation Errors Alert -->
                    @if ($errors->any())
                        <div class="mb-5 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                            <p class="font-semibold mb-1">Please fix the following errors:</p>
                            <ul class="list-disc list-inside text-xs space-y-1 text-rose-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4" novalidate id="loginForm">
                        @csrf

                        <!-- Email Input -->
                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email Address</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                placeholder="yourname@example.com"
                                class="block w-full px-3.5 py-2.5 rounded-lg text-slate-800 text-sm bg-white border @error('email') border-rose-400 ring-1 ring-rose-400 @else border-slate-300 @enderror focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            @error('email')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Input -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label for="password" class="block text-xs font-semibold text-slate-700">Password</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">
                                        Forgot Password?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <input id="password" type="password" name="password" required autocomplete="current-password"
                                    placeholder="Enter your password"
                                    class="block w-full pl-3.5 pr-10 py-2.5 rounded-lg text-slate-800 text-sm bg-white border @error('password') border-rose-400 ring-1 ring-rose-400 @else border-slate-300 @enderror focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <button type="button" id="togglePasswordBtn" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" aria-label="Toggle password visibility">
                                    <i class="fa-regular fa-eye text-xs" id="passwordEyeIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center justify-between pt-1">
                            <label for="remember_me" class="flex items-center cursor-pointer select-none">
                                <input id="remember_me" name="remember" type="checkbox"
                                    class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-slate-300 rounded cursor-pointer">
                                <span class="ml-2 text-sm text-slate-600">Remember me</span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button type="submit"
                                class="w-full flex justify-center items-center py-2.5 px-4 rounded-lg text-sm font-semibold text-white bg-emerald-500 hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 shadow-sm transition duration-150 cursor-pointer">
                                <span>Log In</span>
                            </button>
                        </div>

                        <!-- Register Link -->
                        <div class="text-center pt-4 border-t border-slate-100">
                            <p class="text-sm text-slate-600">
                                Don't have an account?
                                <a href="{{ route('register') }}" class="font-semibold text-emerald-600 hover:text-emerald-700 hover:underline ml-1">
                                    Register
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Footer Note -->
            <p class="text-center text-xs text-slate-500 mt-6">
                &copy; {{ date('Y') }} One-Health Hospital. All rights reserved.
            </p>
        </div>
    </div>

    <!-- Toggle Password Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const togglePasswordBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const passwordEyeIcon = document.getElementById('passwordEyeIcon');

            if (togglePasswordBtn && passwordInput && passwordEyeIcon) {
                togglePasswordBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    passwordEyeIcon.classList.toggle('fa-eye', !isPassword);
                    passwordEyeIcon.classList.toggle('fa-eye-slash', isPassword);
                });
            }
        });
    </script>
</x-guest-layout>
