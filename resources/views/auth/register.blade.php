<x-layouts.app title="User Registration">
    <section class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">User Registration</h1>
        <form class="space-y-4" action="{{ route('users.register') }}" method="POST" novalidate>
            @csrf
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" type="text" name="name" value="{{ old('name') }}" required>
                @error('name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" type="password" name="password" required>
                @error('password')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-gray-700">Password Confirmation</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" type="password" name="password_confirmation" required>
                @error('password_confirmation')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Register</button>
            <a class="block text-center text-sm font-medium text-blue-700 hover:text-blue-900" href=" {{ route('login') }}">Already have an account? Login</a>
        </form>
    </section>
</x-layouts.app>
