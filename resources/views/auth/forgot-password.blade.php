<x-guest-layout>
    <div class="min-h-screen bg-slate-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative overflow-hidden" style="font-family: 'Plus Jakarta Sans', sans-serif; background: radial-gradient(circle at 10% 20%, rgba(0, 217, 165, 0.08) 0%, rgba(248, 250, 252, 1) 90%);">
        
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-100 rounded-full mix-blend-multiply filter blur-3xl opacity-60 pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-teal-100 rounded-full mix-blend-multiply filter blur-3xl opacity-60 pointer-events-none"></div>

        <div class="sm:mx-auto sm:w-full sm:max-w-md px-4 mb-6 flex justify-between items-center z-10">
            <a href="{{ route('login') }}" class="inline-flex items-center text-sm font-semibold text-slate-600 hover:text-emerald-600 transition duration-200">
                <i class="fa-solid fa-arrow-left mr-2 text-emerald-500"></i> Back to Login
            </a>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                Password Recovery
            </span>
        </div>

        <div class="sm:mx-auto sm:w-full sm:max-w-md px-4 z-10">
            <div class="bg-white rounded-3xl shadow-xl p-8 md:p-10 border border-slate-100">
                
                <div class="text-center mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3 text-xl shadow-inner">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">Forgot Password?</h3>
                    <p class="text-sm text-slate-500 mt-2">
                        No worries! Enter your registered email address and we will send you a password reset link.
                    </p>
                </div>

                @if (session('status'))
                    <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-center">
                        <i class="fa-solid fa-circle-check mr-2.5 text-emerald-600 text-base"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                        <div class="flex items-center mb-1 font-semibold">
                            <i class="fa-solid fa-triangle-exclamation mr-2 text-rose-500"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Email Address</label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-regular fa-envelope"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                placeholder="patient@example.com"
                                class="block w-full pl-10 pr-4 py-3 rounded-xl text-slate-800 text-sm bg-slate-50/50 border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition duration-150">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-600 font-medium flex items-center">
                                <i class="fa-solid fa-circle-exclamation mr-1.5 text-xs"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full flex justify-center items-center py-3.5 px-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 shadow-lg shadow-emerald-500/25 transform active:scale-[0.99] transition duration-150 cursor-pointer">
                            <span>Send Password Reset Link</span>
                            <i class="fa-solid fa-paper-plane ml-2 text-xs"></i>
                        </button>
                    </div>

                    <div class="text-center pt-3 border-t border-slate-100">
                        <a href="{{ route('login') }}" class="text-sm font-bold text-emerald-600 hover:text-emerald-700 hover:underline">
                            Return to Login
                        </a>
                    </div>
                </form>
            </div>
            
            <p class="text-center text-xs text-slate-400 mt-6">
                &copy; {{ date('Y') }} One-Health Hospital. All rights reserved.
            </p>
        </div>
    </div>
</x-guest-layout>
