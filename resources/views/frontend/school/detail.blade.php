<x-frontend-layout>
    <div class="min-h-screen bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('frontend.schools') }}"
                   class="inline-flex items-center px-4 py-2 bg-white hover:bg-gray-50 text-gray-700 font-medium rounded-lg shadow-sm transition duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Schools
                </a>
            </div>

            <!-- School Header -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-8">
                    <div class="flex flex-col md:flex-row items-start md:items-center justify-between">
                        <div class="flex items-center">
                            <!-- School Logo - Improved Image Handling -->
                            <div class="h-20 w-20 rounded-full border-4 border-white shadow-lg flex-shrink-0 overflow-hidden bg-white/20">
                                @if($school->logo)
                                    <img
                                        src="{{ Storage::url($school->logo) }}"
                                        alt="{{ $school->name }}"
                                        class="h-full w-full object-cover"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="h-full w-full flex items-center justify-center">
                                        <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <div class="ml-4">
                                <h2 class="text-3xl font-bold text-white">{{ $school->name }}</h2>
                                @if($school->address)
                                    <p class="text-blue-100 mt-1">{{ $school->address }}</p>
                                @endif
                                @if($school->city)
                                    <p class="text-blue-200 text-sm">{{ $school->city }}, {{ $school->province ?? '' }}</p>
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('register', ['school_id' => $school->id]) }}"
                           class="mt-4 md:mt-0 px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition duration-300 inline-flex items-center shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Apply for Admission
                        </a>
                    </div>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-gray-900">{{ $school->students->count() }}</div>
                        <div class="text-sm text-gray-600">Total Students</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-gray-900">{{ $school->teachers->count() }}</div>
                        <div class="text-sm text-gray-600">Total Teachers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-gray-900">{{ $school->schoolClasses->count() }}</div>
                        <div class="text-sm text-gray-600">Total Classes</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-gray-900">{{ $school->sections->count() }}</div>
                        <div class="text-sm text-gray-600">Total Sections</div>
                    </div>
                </div>
            </div>

            <!-- School Details Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- About the School Card -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-2xl font-bold mb-6">About the School</h3>

                        @if($school->description)
                            <div class="prose max-w-none mb-8">
                                {!! $school->description !!}
                            </div>
                        @endif

                        <div class="border-t pt-6">
                            <h4 class="text-lg font-semibold mb-4">School Information</h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @if($school->principal_name)
                                    <div>
                                        <span class="text-sm text-gray-500">Principal</span>
                                        <p class="font-semibold">{{ $school->principal_name }}</p>
                                    </div>
                                @endif

                                @if($school->established_at)
                                    <div>
                                        <span class="text-sm text-gray-500">Established</span>
                                        <p class="font-semibold">
                                            {{ \Carbon\Carbon::parse($school->established_at)->format('F Y') }}
                                        </p>
                                    </div>
                                @endif

                                @if($school->website)
                                    <div>
                                        <span class="text-sm text-gray-500">Website</span>
                                        <a href="{{ $school->website }}"
                                           target="_blank"
                                           class="text-blue-600 hover:underline font-semibold">
                                            Visit Website
                                        </a>
                                    </div>
                                @endif

                                @if($school->district)
                                    <div>
                                        <span class="text-sm text-gray-500">District</span>
                                        <p class="font-semibold">{{ $school->district }}</p>
                                    </div>
                                @endif

                                @if($school->province)
                                    <div>
                                        <span class="text-sm text-gray-500">Province</span>
                                        <p class="font-semibold">{{ $school->province }}</p>
                                    </div>
                                @endif

                                @if($school->country)
                                    <div>
                                        <span class="text-sm text-gray-500">Country</span>
                                        <p class="font-semibold">{{ $school->country }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information Card -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-2xl font-bold mb-6">Contact Information</h3>
                        <div class="space-y-4">
                            @if($school->email)
                                <div class="flex items-start">
                                    <svg class="h-6 w-6 text-gray-400 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-gray-500">Email</p>
                                        <p class="text-gray-900 font-medium">{{ $school->email }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($school->phone)
                                <div class="flex items-start">
                                    <svg class="h-6 w-6 text-gray-400 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-gray-500">Phone</p>
                                        <p class="text-gray-900 font-medium">{{ $school->phone }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($school->address)
                                <div class="flex items-start">
                                    <svg class="h-6 w-6 text-gray-400 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-gray-500">Address</p>
                                        <p class="text-gray-900 font-medium">{{ $school->address }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Quick Actions -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h3>
                        <div class="space-y-3">
                            <a href="{{ route('register', ['school_id' => $school->id]) }}"
                               class="w-full inline-flex justify-center items-center px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg transition duration-300 shadow-md">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Apply Now
                            </a>

                            <button onclick="window.print()"
                                    class="w-full inline-flex justify-center items-center px-4 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-lg transition duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                </svg>
                                Print Details
                            </button>

                            <a href="{{ route('frontend.schools') }}"
                               class="w-full inline-flex justify-center items-center px-4 py-3 border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold rounded-lg transition duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                All Schools
                            </a>
                        </div>
                    </div>

                    <!-- Classes & Sections Quick View -->
                    @if($school->schoolClasses->count() > 0 || $school->sections->count() > 0)
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-4">Classes & Sections</h3>

                            @if($school->schoolClasses->count() > 0)
                                <div class="mb-3">
                                    <p class="text-sm font-semibold text-gray-700 mb-2">Available Classes</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($school->schoolClasses as $class)
                                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm">
                                                {{ $class->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($school->sections->count() > 0)
                                <div>
                                    <p class="text-sm font-semibold text-gray-700 mb-2">Sections</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($school->sections as $section)
                                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm">
                                                {{ $section->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Share -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Share</h3>
                        <div class="flex justify-center space-x-4">
                            <button onclick="shareOnFacebook()"
                                    class="p-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-300">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </button>
                            <button onclick="shareOnTwitter()"
                                    class="p-3 bg-blue-400 hover:bg-blue-500 text-white rounded-lg transition duration-300">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                            </button>
                            <button onclick="shareOnLinkedIn()"
                                    class="p-3 bg-blue-700 hover:bg-blue-800 text-white rounded-lg transition duration-300">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function shareOnFacebook() {
            window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(window.location.href), '_blank', 'width=600,height=400');
        }

        function shareOnTwitter() {
            window.open('https://twitter.com/intent/tweet?url=' + encodeURIComponent(window.location.href) + '&text=Check out {{ $school->name }}!', '_blank', 'width=600,height=400');
        }

        function shareOnLinkedIn() {
            window.open('https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(window.location.href), '_blank', 'width=600,height=400');
        }
    </script>
    @endpush
</x-frontend-layout>
