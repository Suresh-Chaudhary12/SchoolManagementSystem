<!-- ===== ATTRACTIVE HEADER ===== -->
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
                    class="nav-link px-4 py-2 text-sm font-medium text-slate-600 hover:text-indigo-600 rounded-lg transition-all duration-200 active-link">
                    Home
                </a>
                <a href="#"
                    class="nav-link px-4 py-2 text-sm font-medium text-slate-600 hover:text-indigo-600 rounded-lg transition-all duration-200">
                    About
                </a>
                <a href="#"
                    class="nav-link px-4 py-2 text-sm font-medium text-slate-600 hover:text-indigo-600 rounded-lg transition-all duration-200">
                    Features
                </a>
                <a href="#"
                    class="nav-link px-4 py-2 text-sm font-medium text-slate-600 hover:text-indigo-600 rounded-lg transition-all duration-200">
                    Contact
                </a>
            </div>

            {{-- Right Side: Auth & Actions --}}
            <div class="flex items-center gap-2 md:gap-4">



                {{-- Login Button (Alternative State) --}}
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

                {{-- Mobile Menu Toggle --}}
                <button
                    class="md:hidden p-2 rounded-lg text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/50 transition-colors duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation --}}
        <div class="md:hidden py-3 border-t border-slate-100/50">
            <div class="flex flex-wrap items-center justify-center gap-1">
                <a href="#"
                    class="px-3 py-1.5 text-sm font-medium text-indigo-600 bg-indigo-50/50 rounded-lg transition-all duration-200">
                    Home
                </a>
                <a href="#"
                    class="px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/50 rounded-lg transition-all duration-200">
                    About
                </a>
                <a href="#"
                    class="px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/50 rounded-lg transition-all duration-200">
                    Features
                </a>
                <a href="#"
                    class="px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/50 rounded-lg transition-all duration-200">
                    Contact
                </a>
            </div>

        </div>
    </nav>
</header>

{{-- Additional CSS for animations --}}
<style>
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

    .group:hover .group-hover\:block {
        display: block !important;
    }

    /* Smooth dropdown animation */
    .group .absolute {
        opacity: 0;
        transform: translateY(-8px) scale(0.98);
        transition: opacity 0.2s ease, transform 0.2s ease;
        pointer-events: none;
    }

    .group:hover .absolute {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }
</style>
