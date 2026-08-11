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

<!-- SIDEBAR DRAWER -->
<aside id="sidebarDrawer"
    class="fixed top-0 left-0 z-40 h-screen w-72 overflow-y-auto transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:w-64 bg-gradient-to-b from-slate-900 to-slate-800 text-white shadow-2xl flex-shrink-0"
    aria-labelledby="drawer-label">

    <!-- Brand Header -->
    <div class="border-b border-slate-700/50 p-4 bg-gradient-to-r from-slate-900 to-slate-800 sticky top-0 z-10">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full overflow-hidden bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center shadow-lg ring-2 ring-white/20 flex-shrink-0">
                    @if($school?->logo)
                        <img src="{{ asset('storage/' . $school->logo) }}"
                             alt="{{ $school->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-2xl">🎓</span>
                    @endif
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white leading-tight">
                        {{ $school?->name ?? 'N/A' }}
                    </h1>
                    <p class="text-xs text-slate-400 tracking-wider uppercase font-medium">Teacher Portal</p>
                </div>
            </div>
            <button type="button" data-drawer-hide="sidebarDrawer" aria-controls="sidebarDrawer"
                class="lg:hidden text-slate-400 hover:text-white hover:bg-slate-700/50 rounded-lg w-9 h-9 flex items-center justify-center transition-all duration-200">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18 17.94 6M18 18 6.06 6" />
                </svg>
                <span class="sr-only">Close menu</span>
            </button>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 px-3 scrollbar-thin" style="height: calc(100vh - 180px);">

        <!-- Main Menu -->
        <div class="px-3 mb-3">
            <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Main Menu</p>
        </div>

        <!-- Dashboard -->
        <a href="{{ route('teacher.dashboard') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('teacher.dashboard')
                      ? 'bg-gradient-to-r from-blue-600/20 to-purple-600/20 text-white shadow-lg shadow-blue-500/10 border-r-4 border-blue-500'
                      : 'text-slate-300 hover:bg-slate-700/50 hover:text-white hover:translate-x-1' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110 {{ request()->routeIs('teacher.dashboard') ? 'text-blue-400' : 'text-slate-400 group-hover:text-blue-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1m-2 0h2" />
            </svg>
            <span class="flex-1 text-sm font-medium">Dashboard</span>
            @if (request()->routeIs('teacher.dashboard'))
                <span class="w-1.5 h-1.5 bg-blue-400 rounded-full animate-pulse"></span>
            @endif
        </a>

        <!-- Academic Section -->
        <div class="px-3 mt-4 mb-3">
            <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Academic</p>
        </div>

        <!-- Profile -->
        <a href="{{ route('teacher.profile.edit') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('teacher.profile.edit')
                      ? 'bg-gradient-to-r from-blue-600/20 to-purple-600/20 text-white shadow-lg shadow-blue-500/10 border-r-4 border-blue-500'
                      : 'text-slate-300 hover:bg-slate-700/50 hover:text-white hover:translate-x-1' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110 {{ request()->routeIs('teacher.profile.edit') ? 'text-blue-400' : 'text-slate-400 group-hover:text-blue-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span class="flex-1 text-sm font-medium">My Profile</span>
        </a>

        <!-- Attendance -->
        <a href="{{ route('teacher.attendance.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('teacher.attendance.index')
                      ? 'bg-gradient-to-r from-blue-600/20 to-purple-600/20 text-white shadow-lg shadow-blue-500/10 border-r-4 border-blue-500'
                      : 'text-slate-300 hover:bg-slate-700/50 hover:text-white hover:translate-x-1' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110 {{ request()->routeIs('teacher.attendance.index') ? 'text-blue-400' : 'text-slate-400 group-hover:text-blue-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <span class="flex-1 text-sm font-medium">Attendance</span>
        </a>

        <!-- Subjects -->
        <a href="{{ route('teacher.subjects.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('teacher.subjects.index')
                      ? 'bg-gradient-to-r from-blue-600/20 to-purple-600/20 text-white shadow-lg shadow-blue-500/10 border-r-4 border-blue-500'
                      : 'text-slate-300 hover:bg-slate-700/50 hover:text-white hover:translate-x-1' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110 {{ request()->routeIs('teacher.subjects.index') ? 'text-blue-400' : 'text-slate-400 group-hover:text-blue-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <span class="flex-1 text-sm font-medium">Subjects</span>
        </a>

        <!-- Results -->
        <a href="{{ route('teacher.results.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('teacher.results.index')
                      ? 'bg-gradient-to-r from-blue-600/20 to-purple-600/20 text-white shadow-lg shadow-blue-500/10 border-r-4 border-blue-500'
                      : 'text-slate-300 hover:bg-slate-700/50 hover:text-white hover:translate-x-1' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110 {{ request()->routeIs('teacher.results.index') ? 'text-blue-400' : 'text-slate-400 group-hover:text-blue-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span class="flex-1 text-sm font-medium">Results</span>
        </a>

        <!-- Exams -->
        <a href="{{ route('teacher.exams.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('teacher.exams.index')
                      ? 'bg-gradient-to-r from-blue-600/20 to-purple-600/20 text-white shadow-lg shadow-blue-500/10 border-r-4 border-blue-500'
                      : 'text-slate-300 hover:bg-slate-700/50 hover:text-white hover:translate-x-1' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110 {{ request()->routeIs('teacher.exams.index') ? 'text-blue-400' : 'text-slate-400 group-hover:text-blue-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="flex-1 text-sm font-medium">Exams</span>
        </a>

        <!-- Finance Section -->
        <div class="px-3 mt-4 mb-3">
            <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Finance</p>
        </div>

        <!-- Fees -->
        <a href="{{ route('teacher.fees.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('teacher.fees.index')
                      ? 'bg-gradient-to-r from-blue-600/20 to-purple-600/20 text-white shadow-lg shadow-blue-500/10 border-r-4 border-blue-500'
                      : 'text-slate-300 hover:bg-slate-700/50 hover:text-white hover:translate-x-1' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110 {{ request()->routeIs('teacher.fees.index') ? 'text-blue-400' : 'text-slate-400 group-hover:text-blue-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="flex-1 text-sm font-medium">Fees</span>
        </a>

        <!-- Communication Section -->
        <div class="px-3 mt-4 mb-3">
            <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Communication</p>
        </div>

        <!-- Notices -->
        <a href="{{ route('teacher.notices.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('teacher.notices.index')
                      ? 'bg-gradient-to-r from-blue-600/20 to-purple-600/20 text-white shadow-lg shadow-blue-500/10 border-r-4 border-blue-500'
                      : 'text-slate-300 hover:bg-slate-700/50 hover:text-white hover:translate-x-1' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110 {{ request()->routeIs('teacher.notices.index') ? 'text-blue-400' : 'text-slate-400 group-hover:text-blue-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <span class="flex-1 text-sm font-medium">Notices</span>
        </a>

        <!-- Help & Support -->
        <div class="mt-6 pt-4 border-t border-slate-700/50">
            <div class="p-4 bg-gradient-to-r from-blue-600/10 to-purple-600/10 rounded-xl border border-slate-700/30 hover:border-blue-500/30 transition-all duration-300 group cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-lg shadow-lg shadow-purple-500/25 group-hover:scale-110 transition-transform flex-shrink-0">
                        💡
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-white group-hover:text-blue-400 transition-colors">Need Help?</p>
                        <p class="text-xs text-slate-400">Contact support</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-400 ml-auto group-hover:text-blue-400 group-hover:translate-x-1 transition-all"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </div>
        </div>
    </nav>

    <!-- Footer -->
    <div class="p-4 border-t border-slate-700/50 bg-gradient-to-b from-slate-900 to-slate-800 sticky bottom-0">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] text-slate-500 uppercase tracking-wider">Logged in as</p>
                <p class="text-sm font-medium text-white">{{ $user?->name ?? 'Teacher' }}</p>
            </div>
            <div class="flex items-center gap-1">
                <button class="p-2 hover:bg-slate-700/50 rounded-lg transition text-slate-400 hover:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="p-2 hover:bg-red-500/20 rounded-lg transition text-slate-400 hover:text-red-400 group">
                        <svg class="w-4 h-4 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
        <div class="mt-2 text-[10px] text-slate-500">
            v2.0.1 © 2026 SmartSchool
        </div>
    </div>
</aside>

<!-- OVERLAY (for mobile sidebar backdrop) -->
<div data-drawer-backdrop="sidebarDrawer" class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm hidden lg:hidden">
</div>

<!-- Custom scrollbar styles -->
<style>
    .scrollbar-thin::-webkit-scrollbar {
        width: 4px;
    }
    .scrollbar-thin::-webkit-scrollbar-track {
        background: rgba(51, 65, 85, 0.3);
    }
    .scrollbar-thin::-webkit-scrollbar-thumb {
        background: rgba(100, 116, 139, 0.5);
        border-radius: 9999px;
    }
    .scrollbar-thin::-webkit-scrollbar-thumb:hover {
        background: rgba(148, 163, 184, 0.6);
    }
</style>
