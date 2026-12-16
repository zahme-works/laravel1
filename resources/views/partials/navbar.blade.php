<nav class="bg-white border-b border-gray-200">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">

        <a href="{{ route('home') }}" class="text-2xl font-semibold">
            {{ config('app.name') }}
        </a>

        <button
            data-collapse-toggle="navbar-default"
            type="button"
            class="inline-flex items-center justify-center p-2 w-10 h-10 text-gray-500 rounded-lg md:hidden hover:bg-gray-100"
            aria-controls="navbar-default"
            aria-expanded="false"
        >
            <span class="sr-only">Open main menu</span>

            <svg class="w-5 h-5" fill="none" viewBox="0 0 17 14">
                <path
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M1 1h15M1 7h15M1 13h15"
                />
            </svg>
        </button>

        <div class="hidden w-full md:block md:w-auto" id="navbar-default">
            <ul class="font-medium flex flex-col p-4 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:flex-row md:space-x-8 md:mt-0 md:border-0 md:bg-white">

                <li>
                    <a
                        href="{{ route('home') }}"
                        class="block py-2 px-3 rounded md:p-0 {{ request()->routeIs('home') ? 'text-blue-700 font-bold' : 'text-gray-900' }}"
                    >
                        Home
                    </a>
                </li>

                <li>
                    <a
                        href="{{ route('about') }}"
                        class="block py-2 px-3 rounded md:p-0 {{ request()->routeIs('about') ? 'text-blue-700 font-bold' : 'text-gray-900' }}"
                    >
                        About
                    </a>
                </li>

                <li>
                    <a
                        href="{{ route('contact') }}"
                        class="block py-2 px-3 rounded md:p-0 {{ request()->routeIs('contact') ? 'text-blue-700 font-bold' : 'text-gray-900' }}"
                    >
                        Contact
                    </a>
                </li>

                <li>
                    <a
                        href="{{ route('users.index') }}"
                        class="block py-2 px-3 rounded md:p-0 {{ request()->routeIs('users.*') ? 'text-blue-700 font-bold' : 'text-gray-900' }}"
                    >
                        Users
                    </a>
                </li>
                
                <li>
                    <a
                        href="{{ route('products.index') }}"
                        class="block py-2 px-3 rounded md:p-0 {{ request()->routeIs('products.*') ? 'text-blue-700 font-bold' : 'text-gray-900' }}"
                    >
                        Products
                    </a>
                </li>
            </ul>
        </div>

    </div>
</nav>