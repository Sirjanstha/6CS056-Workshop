<nav class="bg-gray-900 px-4 py-4 text-white sm:px-6 lg:px-8">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white hover:text-blue-200">Training Institue</a>

    <div class="flex flex-wrap items-center gap-2">
    @auth
        <a href="{{ route('students.index') }}"
            class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : '' }}">Students</a>

        <a href="{{ route('courses.index') }}"
            class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : '' }}">Courses</a>

        <span class="px-3 py-2 text-sm text-gray-300">Welcome {{ auth()->user()->name }}</span>

        <form action="{{ route('users.logout') }}" method="POST">
            @csrf

            <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white">Logout</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white">Login</a>
        
        <a href="{{ route('users.register') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white">Register</a>
    @endguest
    
    </div>
    </div>
</nav>
