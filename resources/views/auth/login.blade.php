<x-layouts.app title="User Login">
    <section class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">User Login</h1>
        <form class="space-y-4" action="{{ route('users.login.submit') }}" method="POST">
            @csrf
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" type="password" name="password" minlength="8" pattern=".*[^A-Za-z0-9\s].*" required>
                @error('password')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Login</button>
            <a class="block text-center text-sm font-medium text-blue-700 hover:text-blue-900" href=" {{ route('users.register') }}">Don't have an account? Register</a>
        </form>
    </section>
</x-layouts.app>
