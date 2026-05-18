<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Create account</h2>
        <p class="text-slate-400 text-sm mt-1">Set up your admin access</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">
                Full Name
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   required autofocus autocomplete="name"
                   class="w-full bg-slate-900 border border-slate-700 text-white text-sm rounded-lg px-4 py-3 placeholder-slate-600
                          focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all
                          @error('name') border-rose-500 @enderror"
                   placeholder="John Smith">
            @error('name')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">
                Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autocomplete="username"
                   class="w-full bg-slate-900 border border-slate-700 text-white text-sm rounded-lg px-4 py-3 placeholder-slate-600
                          focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all
                          @error('email') border-rose-500 @enderror"
                   placeholder="admin@example.com">
            @error('email')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">
                Password
            </label>
            <input id="password" type="password" name="password"
                   required autocomplete="new-password"
                   class="w-full bg-slate-900 border border-slate-700 text-white text-sm rounded-lg px-4 py-3 placeholder-slate-600
                          focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all
                          @error('password') border-rose-500 @enderror"
                   placeholder="Min. 8 characters">
            @error('password')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">
                Confirm Password
            </label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   required autocomplete="new-password"
                   class="w-full bg-slate-900 border border-slate-700 text-white text-sm rounded-lg px-4 py-3 placeholder-slate-600
                          focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all"
                   placeholder="Repeat password">
            @error('password_confirmation')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="w-full py-3 px-4 bg-violet-600 hover:bg-violet-500 text-white text-sm font-semibold rounded-lg
                       transition-colors shadow-lg shadow-violet-900/40 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 focus:ring-offset-slate-950">
            Create account
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Already have an account?
        <a href="{{ route('login') }}" class="text-violet-400 hover:text-violet-300 font-medium transition-colors">
            Sign in
        </a>
    </p>
</x-guest-layout>
