<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Welcome back</h2>
        <p class="text-slate-400 text-sm mt-1">Sign in to your admin account</p>
    </div>

    @if(session('status'))
        <div class="mb-5 p-3 bg-emerald-500/10 border border-emerald-500/20 rounded-lg text-sm text-emerald-400">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">
                Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   class="w-full bg-slate-900 border border-slate-700 text-white text-sm rounded-lg px-4 py-3 placeholder-slate-600
                          focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all
                          @error('email') border-rose-500 @enderror"
                   placeholder="admin@example.com">
            @error('email')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-xs font-semibold text-slate-400 uppercase tracking-widest">
                    Password
                </label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-xs text-violet-400 hover:text-violet-300 transition-colors">
                        Forgot password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password"
                   required autocomplete="current-password"
                   class="w-full bg-slate-900 border border-slate-700 text-white text-sm rounded-lg px-4 py-3 placeholder-slate-600
                          focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all
                          @error('password') border-rose-500 @enderror"
                   placeholder="••••••••">
            @error('password')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-2">
            <input id="remember_me" type="checkbox" name="remember"
                   class="w-4 h-4 rounded border-slate-700 bg-slate-900 text-violet-600 focus:ring-violet-500">
            <label for="remember_me" class="text-sm text-slate-400">Remember me</label>
        </div>

        <button type="submit"
                class="w-full py-3 px-4 bg-violet-600 hover:bg-violet-500 text-white text-sm font-semibold rounded-lg
                       transition-colors shadow-lg shadow-violet-900/40 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 focus:ring-offset-slate-950">
            Sign in
        </button>
    </form>

</x-guest-layout>
