<x-frontend-layout>
    <div class="min-h-screen bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-8">
                    <h2 class="text-3xl font-bold text-white text-center">
                        Our Partner Schools
                    </h2>
                    <p class="text-blue-100 text-center mt-2">
                        Browse through our list of partner schools and find the perfect fit for your child.
                    </p>
                </div>

                <!-- Search Section -->
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <form action="{{ route('frontend.schools') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input type="text" name="search" placeholder="Search schools by name or location..."
                                    value="{{ request('search') }}"
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit"
                                class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-300">
                                Search
                            </button>
                            @if (request('search'))
                                <a href="{{ route('frontend.schools') }}"
                                    class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition duration-300">
                                    Clear
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Schools Grid -->
            @if ($schools->count() > 0)
                <!-- Results count -->
                <div class="mb-4 text-sm text-gray-600">
                    Showing {{ $schools->firstItem() ?? 0 }} - {{ $schools->lastItem() ?? 0 }} of
                    {{ $schools->total() }} schools
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($schools as $school)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300 flex flex-col">
                            <!-- School Image Container - Fixed height with object-fit -->
                            <div class="h-48 bg-gray-200 relative overflow-hidden">
                                @if ($school->logo)
                                    <img
                                        src="{{ Storage::url($school->logo) }}"
                                        alt="{{ $school->name }}"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                                        <span class="text-white text-4xl font-bold">{{ substr($school->name, 0, 2) }}</span>
                                    </div>
                                @endif

                                <!-- Status Badge -->
                                <span class="absolute top-4 right-4 px-3 py-1 bg-green-500 text-white text-xs font-semibold rounded-full shadow-md">
                                    Active
                                </span>
                            </div>

                            <!-- School Details -->
                            <div class="p-6 flex-grow flex flex-col">
                                <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-1">{{ $school->name }}</h3>

                                @if ($school->address)
                                    <p class="text-sm text-gray-600 mb-3 flex items-start line-clamp-2">
                                        <svg class="h-5 w-5 text-gray-400 mr-2 flex-shrink-0 mt-0.5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>{{ $school->address }}</span>
                                    </p>
                                @endif

                                @if ($school->phone)
                                    <p class="text-sm text-gray-600 mb-3 flex items-start">
                                        <svg class="h-5 w-5 text-gray-400 mr-2 flex-shrink-0 mt-0.5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        <span>{{ $school->phone }}</span>
                                    </p>
                                @endif

                                <!-- Stats -->
                                <div class="grid grid-cols-3 gap-2 text-center border-t border-gray-100 pt-3 mt-auto">
                                    <div>
                                        <div class="text-sm font-semibold text-gray-700">
                                            {{ $school->students_count ?? 0 }}</div>
                                        <div class="text-xs text-gray-500">Students</div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-700">
                                            {{ $school->teachers_count ?? 0 }}</div>
                                        <div class="text-xs text-gray-500">Teachers</div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-700">
                                            {{ $school->school_classes_count ?? 0 }}</div>
                                        <div class="text-xs text-gray-500">Classes</div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="mt-4 flex flex-col sm:flex-row gap-2">
                                    <a href="{{ route('frontend.school.detail', $school->id) }}"
                                        class="flex-1 text-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition duration-300">
                                        View Details
                                    </a>
                                    <a href="{{ route('register', ['school_id' => $school->id]) }}"
                                        class="flex-1 text-center px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg transition duration-300">
                                        Apply Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8 bg-white rounded-lg shadow-md px-6 py-4">
                    {{ $schools->links() }}
                </div>
            @else
                <!-- No Results -->
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <div class="flex justify-center mb-4">
                        <svg class="h-24 w-24 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Schools Found</h3>
                    <p class="text-gray-600">Try adjusting your search criteria or check back later.</p>
                    <div class="mt-4">
                        <a href="{{ route('frontend.schools') }}"
                            class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Clear Search
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-frontend-layout>
