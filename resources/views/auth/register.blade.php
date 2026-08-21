<x-guest-layout>
    <div class="min-h-screen bg-slate-100 flex flex-col justify-center py-10 sm:px-6 lg:px-8" style="font-family: 'Plus Jakarta Sans', sans-serif;">
        
        <!-- Top Navigation -->
        <div class="sm:mx-auto sm:w-full sm:max-w-5xl px-4 mb-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-emerald-600 transition duration-150">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back to Home
            </a>
            <a href="{{ url('/') }}" class="text-xl font-bold text-slate-800">
                One<span class="text-emerald-500">-Health</span>
            </a>
        </div>

        <div class="sm:mx-auto sm:w-full sm:max-w-5xl px-4">
            <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-slate-200 grid grid-cols-1 lg:grid-cols-12">
                
                <!-- Left Sidebar -->
                <div class="lg:col-span-4 bg-slate-900 p-8 text-white flex flex-col justify-between">
                    <div>
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-10 h-10 rounded-lg bg-emerald-500 flex items-center justify-center text-white font-bold text-lg">
                                <i class="fa-solid fa-hospital"></i>
                            </div>
                            <span class="text-xl font-bold">One-Health</span>
                        </div>

                        <h2 class="text-xl font-bold mb-3">Patient Registration</h2>
                        <p class="text-slate-300 text-sm leading-relaxed mb-6">
                            Register your account to book doctor appointments, access prescriptions, and manage your health records.
                        </p>

                        <div class="space-y-3 text-sm text-slate-300">
                            <div class="flex items-center space-x-3">
                                <i class="fa-solid fa-check text-emerald-400"></i>
                                <span>Book appointments online</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <i class="fa-solid fa-check text-emerald-400"></i>
                                <span>View medical prescriptions</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <i class="fa-solid fa-check text-emerald-400"></i>
                                <span>Connect with specialized doctors</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 mt-6 border-t border-slate-800 text-xs text-slate-400">
                        <p>Hospital Hotline: +94 025 224 7302</p>
                    </div>
                </div>

                <!-- Right Form: Registration Inputs -->
                <div class="lg:col-span-8 p-8 sm:p-10">
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-slate-800">Create an Account</h1>
                        <p class="text-sm text-slate-500 mt-1">Please fill in your details to register as a patient.</p>
                    </div>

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

                    <form method="POST" action="{{ route('register') }}" class="space-y-4" novalidate id="registerForm">
                        @csrf

                        <!-- Row 1: Name & NIC -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Full Name -->
                            <div>
                                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Full Name <span class="text-rose-500">*</span>
                                </label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                                    placeholder="e.g. John Doe"
                                    class="block w-full px-3.5 py-2.5 rounded-lg text-slate-800 text-sm bg-white border @error('name') border-rose-400 ring-1 ring-rose-400 @else border-slate-300 @enderror focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                @error('name')
                                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- NIC -->
                            <div>
                                <label for="nic" class="block text-xs font-semibold text-slate-700 mb-1">
                                    NIC Number <span class="text-rose-500">*</span>
                                </label>
                                <input id="nic" type="text" name="nic" value="{{ old('nic') }}" required autocomplete="nic"
                                    placeholder="e.g. 199512345678 or 951234567V"
                                    class="block w-full px-3.5 py-2.5 rounded-lg text-slate-800 text-sm bg-white border @error('nic') border-rose-400 ring-1 ring-rose-400 @else border-slate-300 @enderror focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                @error('nic')
                                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 2: Email & Phone -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Email Address <span class="text-rose-500">*</span>
                                </label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                                    placeholder="patient@example.com"
                                    class="block w-full px-3.5 py-2.5 rounded-lg text-slate-800 text-sm bg-white border @error('email') border-rose-400 ring-1 ring-rose-400 @else border-slate-300 @enderror focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                @error('email')
                                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Phone Number <span class="text-rose-500">*</span>
                                </label>
                                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel"
                                    placeholder="e.g. +94 77 123 4567"
                                    class="block w-full px-3.5 py-2.5 rounded-lg text-slate-800 text-sm bg-white border @error('phone') border-rose-400 ring-1 ring-rose-400 @else border-slate-300 @enderror focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                @error('phone')
                                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 3: Address -->
                        <div>
                            <label for="address" class="block text-xs font-semibold text-slate-700 mb-1">
                                Residential Address <span class="text-rose-500">*</span>
                            </label>
                            <input id="address" type="text" name="address" value="{{ old('address') }}" required autocomplete="street-address"
                                placeholder="e.g. No. 123, Galle Road, Colombo"
                                class="block w-full px-3.5 py-2.5 rounded-lg text-slate-800 text-sm bg-white border @error('address') border-rose-400 ring-1 ring-rose-400 @else border-slate-300 @enderror focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            @error('address')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Row 4: Password & Confirm Password -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Password <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <input id="password" type="password" name="password" required autocomplete="new-password"
                                        placeholder="Min. 8 characters"
                                        class="block w-full pl-3.5 pr-10 py-2.5 rounded-lg text-slate-800 text-sm bg-white border @error('password') border-rose-400 ring-1 ring-rose-400 @else border-slate-300 @enderror focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                    <button type="button" id="toggleRegPasswordBtn" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" aria-label="Toggle password visibility">
                                        <i class="fa-regular fa-eye text-xs" id="regPasswordEyeIcon"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Confirm Password <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                        placeholder="Re-enter password"
                                        class="block w-full pl-3.5 pr-10 py-2.5 rounded-lg text-slate-800 text-sm bg-white border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                    <button type="button" id="toggleRegConfirmPasswordBtn" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" aria-label="Toggle confirm password visibility">
                                        <i class="fa-regular fa-eye text-xs" id="regConfirmPasswordEyeIcon"></i>
                                    </button>
                                </div>
                                <div id="passwordMatchMessage" class="mt-1 text-xs hidden"></div>
                            </div>
                        </div>

                        <!-- Terms & Privacy (if enabled) -->
                        @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                            <div class="pt-1">
                                <label for="terms" class="flex items-start cursor-pointer select-none">
                                    <input id="terms" name="terms" type="checkbox" required
                                        class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-slate-300 rounded cursor-pointer mt-0.5">
                                    <span class="ml-2 text-xs text-slate-600 leading-relaxed">
                                        {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                            'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="font-semibold text-emerald-600 hover:underline">'.__('Terms of Service').'</a>',
                                            'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="font-semibold text-emerald-600 hover:underline">'.__('Privacy Policy').'</a>',
                                        ]) !!}
                                    </span>
                                </label>
                                @error('terms')
                                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button type="submit"
                                class="w-full flex justify-center items-center py-2.5 px-4 rounded-lg text-sm font-semibold text-white bg-emerald-500 hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 shadow-sm transition duration-150 cursor-pointer">
                                <span>Register</span>
                            </button>
                        </div>

                        <!-- Login Link -->
                        <div class="text-center pt-3 border-t border-slate-100">
                            <p class="text-sm text-slate-600">
                                Already have an account?
                                <a href="{{ route('login') }}" class="font-semibold text-emerald-600 hover:text-emerald-700 hover:underline ml-1">
                                    Log In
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
            // Password toggle
            const toggleRegPasswordBtn = document.getElementById('toggleRegPasswordBtn');
            const passwordInput = document.getElementById('password');
            const regPasswordEyeIcon = document.getElementById('regPasswordEyeIcon');

            if (toggleRegPasswordBtn && passwordInput && regPasswordEyeIcon) {
                toggleRegPasswordBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    regPasswordEyeIcon.classList.toggle('fa-eye', !isPassword);
                    regPasswordEyeIcon.classList.toggle('fa-eye-slash', isPassword);
                });
            }

            // Confirm password toggle
            const toggleRegConfirmPasswordBtn = document.getElementById('toggleRegConfirmPasswordBtn');
            const passwordConfirmInput = document.getElementById('password_confirmation');
            const regConfirmPasswordEyeIcon = document.getElementById('regConfirmPasswordEyeIcon');

            if (toggleRegConfirmPasswordBtn && passwordConfirmInput && regConfirmPasswordEyeIcon) {
                toggleRegConfirmPasswordBtn.addEventListener('click', function () {
                    const isPassword = passwordConfirmInput.getAttribute('type') === 'password';
                    passwordConfirmInput.setAttribute('type', isPassword ? 'text' : 'password');
                    regConfirmPasswordEyeIcon.classList.toggle('fa-eye', !isPassword);
                    regConfirmPasswordEyeIcon.classList.toggle('fa-eye-slash', isPassword);
                });
            }

            // Real-time password match check
            const matchMsg = document.getElementById('passwordMatchMessage');
            function checkPasswordMatch() {
                if (!passwordInput || !passwordConfirmInput || !matchMsg) return;
                
                const pwd = passwordInput.value;
                const confirmPwd = passwordConfirmInput.value;

                if (confirmPwd.length === 0) {
                    matchMsg.classList.add('hidden');
                    return;
                }

                matchMsg.classList.remove('hidden');
                if (pwd === confirmPwd) {
                    matchMsg.innerHTML = '<span class="text-emerald-600 font-medium">Passwords match</span>';
                    passwordConfirmInput.classList.remove('border-rose-400', 'ring-1', 'ring-rose-400');
                    passwordConfirmInput.classList.add('border-emerald-400');
                } else {
                    matchMsg.innerHTML = '<span class="text-rose-600 font-medium">Passwords do not match</span>';
                    passwordConfirmInput.classList.remove('border-emerald-400');
                    passwordConfirmInput.classList.add('border-rose-400', 'ring-1', 'ring-rose-400');
                }
            }

            if (passwordInput && passwordConfirmInput) {
                passwordInput.addEventListener('input', checkPasswordMatch);
                passwordConfirmInput.addEventListener('input', checkPasswordMatch);
            }
        });
    </script>
</x-guest-layout>
