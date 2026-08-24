<header
    class="sticky top-0 z-50 w-full bg-white/80 backdrop-blur-xl border-b border-white/20 shadow-sm transition-all duration-300">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-20">

            {{-- Logo --}}
            <div class="flex items-center gap-2 md:gap-3 shrink-0">
                <div
                    class="w-10 h-10 md:w-12 md:h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200/50 transition hover:scale-105 duration-200">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l9-5-9-5-9 5 9 5z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222">
                        </path>
                    </svg>
                </div>
                <span class="text-xl md:text-2xl font-extrabold tracking-tight">
                    <span
                        class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Smart</span>
                    <span class="text-slate-700 font-light">School</span>
                </span>
            </div>

            {{-- Navigation Links (Desktop) --}}
            <div class="hidden md:flex items-center gap-1 lg:gap-2">
                <a href="{{ route('home') }}"
                    class="nav-link px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('home') ? 'text-indigo-600 active-link' : 'text-slate-600 hover:text-indigo-600' }}">
                    Home
                </a>
                <a href="{{ route('about') }}"
                    class="nav-link px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('about') ? 'text-indigo-600 active-link' : 'text-slate-600 hover:text-indigo-600' }}">
                    About
                </a>
                <a href="{{ route('frontend.schools') }}"
                    class="nav-link px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('frontend.schools') || request()->routeIs('frontend.school.detail') ? 'text-indigo-600 active-link' : 'text-slate-600 hover:text-indigo-600' }}">
                    Schools
                </a>
                <a href="{{route('feature')}}"
                    class="nav-link px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->is('features') ? 'text-indigo-600 active-link' : 'text-slate-600 hover:text-indigo-600' }}">
                    Features
                </a>
                <a href="{{route('contact')}}"
                    class="nav-link px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->is('contact') ? 'text-indigo-600 active-link' : 'text-slate-600 hover:text-indigo-600' }}">
                    Contact
                </a>
            </div>

            {{-- Right Side: Auth & Actions --}}
            <div class="flex items-center gap-2 md:gap-4">

                {{-- Login Button --}}
                <a href="{{ route('login') }}"
                    class="hidden md:flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:text-indigo-600 border-2 border-slate-200 hover:border-indigo-400 rounded-full transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                        </path>
                    </svg>
                    Login
                </a>

                {{-- Register as Student --}}
                <a href="{{ route('register') }}"
                    class="hidden md:flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-full shadow-md shadow-indigo-200/50 transition-all duration-200 hover:shadow-lg hover:shadow-indigo-300/50 hover:scale-105">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                        </path>
                    </svg>
                    Student Registration
                </a>

                {{-- Mobile Menu Toggle (Flowbite Drawer Trigger) --}}
                <button
                    data-drawer-target="drawer-navigation"
                    data-drawer-show="drawer-navigation"
                    aria-controls="drawer-navigation"
                    class="md:hidden p-2 rounded-lg text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/50 transition-colors duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>
</header>

{{-- ===== FLOWBITE DRAWER NAVIGATION ===== --}}
<div id="drawer-navigation"
     class="fixed top-0 left-0 z-50 h-screen p-4 overflow-y-auto transition-transform -translate-x-full bg-white shadow-2xl w-80 border-r border-gray-200"
     tabindex="-1"
     aria-labelledby="drawer-navigation-label">

    {{-- Drawer Header --}}
    <div class="border-b border-gray-200 pb-4 flex items-center relative">
        <a href="{{ route('home') }}" class="flex items-center space-x-2 rtl:space-x-reverse">
            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200/50">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z">
                    </path>
                </svg>
            </div>
            <span class="text-xl font-extrabold tracking-tight">
                <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Smart</span>
                <span class="text-slate-700 font-light">School</span>
            </span>
        </a>
        <button
            type="button"
            data-drawer-hide="drawer-navigation"
            aria-controls="drawer-navigation"
            class="text-gray-500 bg-transparent hover:text-gray-700 hover:bg-gray-100 rounded-lg w-9 h-9 absolute top-0 end-0 flex items-center justify-center transition-colors">
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/>
            </svg>
            <span class="sr-only">Close menu</span>
        </button>
    </div>

    {{-- Drawer Navigation Links --}}
    <div class="py-5 overflow-y-auto">
        <ul class="space-y-2 font-medium">

            <li>
                <a href="{{ route('home') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 group' }}">
                    <svg class="shrink-0 w-5 h-5 transition duration-75 {{ request()->routeIs('home') ? 'text-indigo-600' : 'group-hover:text-indigo-600' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m-4-4h8M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6Z"/>
                    </svg>
                    <span class="flex-1 ms-3 whitespace-nowrap">Home</span>
                </a>
            </li>

            <li>
                <a href="{{ route('about') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('about') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 group' }}">
                    <svg class="shrink-0 w-5 h-5 transition duration-75 {{ request()->routeIs('about') ? 'text-indigo-600' : 'group-hover:text-indigo-600' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v14M9 5v14M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>
                    </svg>
                    <span class="flex-1 ms-3 whitespace-nowrap">About Us</span>
                </a>
            </li>

            <li>
                <a href="{{ route('frontend.schools') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('frontend.schools') || request()->routeIs('frontend.school.detail') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 group' }}">
                    <svg class="shrink-0 w-5 h-5 transition duration-75 {{ request()->routeIs('frontend.schools') || request()->routeIs('frontend.school.detail') ? 'text-indigo-600' : 'group-hover:text-indigo-600' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5m-4 0h4"/>
                    </svg>
                    <span class="flex-1 ms-3 whitespace-nowrap">Schools</span>
                </a>
            </li>

            <li>
                <a href="{{route('feature')}}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('features') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 group' }}">
                    <svg class="shrink-0 w-5 h-5 transition duration-75 {{ request()->is('features') ? 'text-indigo-600' : 'group-hover:text-indigo-600' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 19h4a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-2m-2.236-4a3 3 0 1 0 0-4M3 18v-1a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Zm8-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    </svg>
                    <span class="flex-1 ms-3 whitespace-nowrap">Features</span>
                </a>
            </li>

            <li>
                <a href="{{route('contact')}}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('contact') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 group' }}">
                    <svg class="shrink-0 w-5 h-5 transition duration-75 {{ request()->is('contact') ? 'text-indigo-600' : 'group-hover:text-indigo-600' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.03v13m0-13c-2.819-.831-4.715-1.076-8.029-1.023A.99.99 0 0 0 3 9v11.013a.99.99 0 0 0 1.02.998c3.296-.048 5.156.049 7.942.99m0-13c2.819-.831 4.715-1.076 8.029-1.023A.99.99 0 0 1 21 9v11.013a.99.99 0 0 1-1.02.998c-3.296-.048-5.156.049-7.942.99M12 6.03V19"/>
                    </svg>
                    <span class="flex-1 ms-3 whitespace-nowrap">Contact Us</span>
                </a>
            </li>

            {{-- Divider --}}
            <li class="border-t border-gray-200 pt-2 mt-2">
                <a href="{{ route('login') }}" class="flex items-center px-3 py-2.5 text-gray-700 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 group transition-all duration-200">
                    <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-indigo-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2"/>
                    </svg>
                    <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                </a>
            </li>

            <li>
                <a href="{{ route('register') }}" class="flex items-center px-3 py-2.5 text-white bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl hover:from-indigo-700 hover:to-purple-700 shadow-md shadow-indigo-200/50 transition-all duration-200 group">
                    <svg class="shrink-0 w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    <span class="flex-1 ms-3 whitespace-nowrap">Student Registration</span>
                </a>
            </li>
        </ul>
    </div>
</div>

{{-- ===== STYLES ===== --}}
<style>
    /* Nav link underline animation */
    .nav-link {
        position: relative;
    }

    .nav-link::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #6366f1, #8b5cf6);
        border-radius: 4px;
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .nav-link:hover::after {
        width: 70%;
    }

    .active-link::after {
        width: 70% !important;
    }

    /* Drawer smooth transition */
    #drawer-navigation {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Dropdown arrow rotation */
    #dropdown-example:not(.hidden) + button svg:last-child {
        transform: rotate(180deg);
    }
</style>
