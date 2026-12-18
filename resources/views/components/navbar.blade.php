
<nav class="flex w-full flex-col items-center gap-4 bg-gray-900 px-4 py-4 text-white sm:px-6 md:flex-row md:justify-between lg:px-8">
    <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight text-white">Training Institute</a>

    <div class="flex w-full flex-col items-stretch gap-2 sm:w-auto sm:flex-row sm:items-center">
        @auth
            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition">
                Students
            </a>

            <a href="{{ route('courses.index') }}"
               class="{{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition">
                Courses
            </a>

            <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                @csrf

                <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm font-medium text-gray-300 transition hover:bg-gray-700 hover:text-white sm:w-auto">
                    Logout
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}"
               class="{{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="{{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition">
                Register
            </a>
        @endguest
    </div>
</nav>
