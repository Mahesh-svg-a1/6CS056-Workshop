<nav class="bg-gray-900 px-4 py-4 text-white sm:px-6">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-xl font-bold hover:text-gray-200">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">
            @guest
                <a
                    href="{{ route('register') }}"
                    class="{{ request()->routeIs('register') ? 'rounded-md bg-blue-600 px-3 py-2 text-white' : 'rounded-md px-3 py-2 text-gray-200 hover:bg-gray-800 hover:text-white' }}"
                >
                    Register
                </a>

                <a
                    href="{{ route('login') }}"
                    class="{{ request()->routeIs('login') ? 'rounded-md bg-blue-600 px-3 py-2 text-white' : 'rounded-md px-3 py-2 text-gray-200 hover:bg-gray-800 hover:text-white' }}"
                >
                    Login
                </a>
            @endguest

            @auth
                <a
                    href="{{ route('students.index') }}"
                    class="{{ request()->routeIs('students.*') ? 'rounded-md bg-blue-600 px-3 py-2 text-white' : 'rounded-md px-3 py-2 text-gray-200 hover:bg-gray-800 hover:text-white' }}"
                >
                    Students
                </a>

                <a
                    href="{{ route('courses.index') }}"
                    class="{{ request()->routeIs('courses.*') ? 'rounded-md bg-blue-600 px-3 py-2 text-white' : 'rounded-md px-3 py-2 text-gray-200 hover:bg-gray-800 hover:text-white' }}"
                >
                    Courses
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="cursor-pointer rounded-md px-3 py-2 text-gray-200 hover:bg-gray-800 hover:text-white"
                    >
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>