<x-guest-layout>
    <div class="min-h-screen bg-slate-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative overflow-hidden" style="font-family: 'Plus Jakarta Sans', sans-serif; background: radial-gradient(circle at 10% 20%, rgba(0, 217, 165, 0.08) 0%, rgba(248, 250, 252, 1) 90%);">
        
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-100 rounded-full mix-blend-multiply filter blur-3xl opacity-60 pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-teal-100 rounded-full mix-blend-multiply filter blur-3xl opacity-60 pointer-events-none"></div>

        <div class="sm:mx-auto sm:w-full sm:max-w-md px-4 mb-6 flex justify-between items-center z-10">
            <a href="{{ route('login') }}" class="inline-flex items-center text-sm font-semibold text-slate-600 hover:text-emerald-600 transition duration-200">
                <i class="fa-solid fa-arrow-left mr-2 text-emerald-500"></i> Back to Login
            </a>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                Password Reset
            </span>
        </div>

        <div class="sm:mx-auto sm:w-full sm:max-w-md px-4 z-10">
            <div class="bg-white rounded-3xl shadow-xl p-8 md:p-10 border border-slate-100">
                
                <div class="text-center mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3 text-xl shadow-inner">
                        <i class="fa-solid fa-lock-open"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">Set New Password</h3>
                    <p class="text-sm text-slate-500 mt-2">
                        Please choose a strong, secure new password for your One-Health hospital account.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                        <div class="flex items-center mb-1 font-semibold">
                            <i class="fa-solid fa-triangle-exclamation mr-2 text-rose-500"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Email Address</label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-regular fa-envelope"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                                placeholder="patient@example.com"
                                class="block w-full pl-10 pr-4 py-3 rounded-xl text-slate-800 text-sm bg-slate-50/50 border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition duration-150">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">New Password</label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                placeholder="••••••••"
                                class="block w-full pl-10 pr-4 py-3 rounded-xl text-slate-800 text-sm bg-slate-50/50 border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition duration-150">
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Confirm New Password</label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-shield-check"></i>
                            </div>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                placeholder="••••••••"
                                class="block w-full pl-10 pr-4 py-3 rounded-xl text-slate-800 text-sm bg-slate-50/50 border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition duration-150">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            style="background-color: #00D9A5;"
                            class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-md text-sm font-bold text-white hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition duration-200">
                            <i class="fa-solid fa-key mr-2 mt-0.5"></i> Reset Password
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-guest-layout>
