<nav class="bg-indigo-950 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between py-4 gap-4">

            <a href="{{ auth()->check() ? route('courses.index') : route('login') }}"
               class="text-xl font-bold tracking-tight">
                <span class="text-indigo-300">Training</span> Institute
            </a>

            <div class="flex flex-wrap items-center gap-2">

                @guest
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-lg text-sm hover:bg-indigo-800 transition
                       {{ request()->routeIs('login') ? 'bg-indigo-800' : '' }}">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-400 text-sm font-semibold transition
                       {{ request()->routeIs('register') ? 'ring-2 ring-white' : '' }}">
                        Register
                    </a>
                @endguest

                @auth
                    <a href="{{ route('courses.index') }}"
                       class="px-4 py-2 rounded-lg text-sm transition hover:bg-indigo-800
                       {{ request()->routeIs('courses.*') ? 'bg-indigo-800' : '' }}">
                        Courses
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="px-4 py-2 rounded-lg text-sm transition hover:bg-indigo-800
                       {{ request()->routeIs('students.*') ? 'bg-indigo-800' : '' }}">
                        Students
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="px-4 py-2 bg-rose-500 hover:bg-rose-600 rounded-lg text-sm font-semibold transition cursor-pointer">
                            Log Out
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </div>
</nav>