<nav class="bg-gray-900 text-white px-4 py-4 sm:px-6">
    <div class="max-w-7xl mx-auto flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <!-- Application Name -->
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-wide hover:text-blue-300">
            Training Institute
        </a>

        <!-- Navigation Links -->
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-4">

            @guest
                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 transition">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 transition">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md transition
                   {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'hover:bg-gray-700' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md transition
                   {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'hover:bg-gray-700' }}">
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded-md hover:bg-red-600 transition cursor-pointer">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>