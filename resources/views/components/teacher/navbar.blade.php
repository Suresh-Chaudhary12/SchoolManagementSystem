@props([
    'school' => null,
    'user' => null
])

@php
    if (!$user) {
        $user = auth()->user();
    }
    if (!$school) {
        $school = $user?->teacher?->school;
    }
@endphp

<header class="bg-white shadow-sm border-b border-gray-200 w-full sticky top-0 z-40">
    <div class="flex justify-between items-center px-4 sm:px-6 py-3 sm:py-4">

        <!-- Left Section -->
        <div class="flex items-center gap-3">
            <!-- Mobile Menu Toggle -->
            <button data-drawer-toggle="sidebarDrawer"
                class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg hover:bg-gray-100 transition-all duration-200 group">
                <svg class="w-6 h-6 text-gray-700 group-hover:scale-110 transition-transform" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <span class="sr-only">Toggle Sidebar</span>
            </button>

            <!-- School Logo -->
            @if($school?->logo)
                <img
                    src="{{ asset('storage/' . $school->logo) }}"
                    alt="{{ $school->name }}"
                    class="w-10 h-10 rounded-full object-cover border border-gray-200 flex-shrink-0"
                >
            @else
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-xl flex-shrink-0 shadow-md">
                    🎓
                </div>
            @endif

            <!-- School Name -->
            <div class="hidden sm:block">
                <h1 class="text-lg font-bold text-gray-800 leading-tight">
                    {{ $school?->name ?? 'SmartSchool' }}
                </h1>
                <p class="text-xs text-gray-500 font-medium">
                    Teacher Portal
                </p>
            </div>
        </div>

        <!-- Right Section -->
        <div class="flex items-center gap-4">
            <!-- Date Badge -->
            <div class="hidden lg:flex items-center gap-2 px-3 py-2 bg-gray-50 rounded-lg border border-gray-200">
                <svg class="w-4 h-4 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="text-sm text-gray-600 whitespace-nowrap font-medium">
                    {{ now()->format('l, F j, Y') }}
                </span>
            </div>

            <!-- User Profile -->
            <a href="{{ route('teacher.profile.edit') }}"
               class="flex items-center gap-3 pl-4 border-l border-gray-200 hover:bg-gray-50 rounded-full px-3 py-2 transition-all duration-200 group">

                <div class="text-right hidden md:block">
                    <p class="text-sm font-semibold text-gray-800 group-hover:text-blue-600 transition">
                        {{ $user->name }}
                    </p>
                    <p class="text-xs text-gray-500 truncate max-w-[150px]">
                        {{ $user->email }}
                    </p>
                </div>

                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 flex items-center justify-center text-white font-semibold text-sm shadow-md flex-shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            </a>
        </div>
    </div>
</header>
