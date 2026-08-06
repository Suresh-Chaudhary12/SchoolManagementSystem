<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-40">
    <div class="flex justify-between items-center px-6 py-4">
        <!-- Left Section -->
        <div class="flex items-center gap-4">
            <button id="sidebarToggle" class="lg:hidden text-gray-600 hover:text-gray-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div>
                @if (auth()->user()?->student?->school?->logo)
                    <img src="{{ asset('storage/' . auth()->user()->student->school->logo) }}"
                        class="w-8 h-8 rounded-full object-cover">
                @else
                    🎓
                @endif

                <h1 class="text-xl font-bold text-gray-800">
                    {{ auth()->user()?->student?->school?->name ?? 'SmartSchool' }}
                </h1>
            </div>
        </div>

        <!-- Right Section -->
        <div class="flex items-center gap-4">
            <!-- Date Display -->
            <div class="hidden md:flex items-center gap-2 px-3 py-1.5 bg-gray-50 rounded-lg border border-gray-200">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-sm text-gray-600 font-medium">
                    {{ \Carbon\Carbon::now()->format('l, F j, Y') }}
                </span>
            </div>

            <!-- User Info - Clickable to Profile -->
            <a href="{{ route('student.profile') }}"
                class="flex items-center gap-3 pl-4 border-l border-gray-200 hover:bg-gray-50 rounded-full pl-4 pr-3 py-1 transition cursor-pointer">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-gray-700">{{ Auth::user()?->name ?? 'Student' }}</p>
                    <p class="text-xs text-gray-500">{{ Auth::user()?->email ?? '' }}</p>
                </div>

                <div class="flex items-center gap-2">
                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-xs">
                        {{ substr(Auth::user()?->name ?? 'S', 0, 1) }}
                    </div>

                </div>
            </a>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sidebar Toggle for Mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                const sidebar = document.getElementById('sidebarDrawer');
                if (sidebar) {
                    sidebar.classList.toggle('-translate-x-full');
                }
                const overlay = document.querySelector('[data-drawer-backdrop="sidebarDrawer"]');
                if (overlay) {
                    overlay.classList.toggle('hidden');
                }
            });
        }

        // Close sidebar on outside click (mobile)
        const overlay = document.querySelector('[data-drawer-backdrop="sidebarDrawer"]');
        if (overlay) {
            overlay.addEventListener('click', function() {
                const sidebar = document.getElementById('sidebarDrawer');
                if (sidebar) {
                    sidebar.classList.add('-translate-x-full');
                }
                overlay.classList.add('hidden');
            });
        }

        // Close sidebar on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const sidebar = document.getElementById('sidebarDrawer');
                const overlay = document.querySelector('[data-drawer-backdrop="sidebarDrawer"]');
                if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.add('-translate-x-full');
                    if (overlay) {
                        overlay.classList.add('hidden');
                    }
                }
            }
        });
    });
</script>
