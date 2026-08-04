<x-frontend-layout>
    <!-- Hero Section with Animated Background -->
    <section class="relative overflow-hidden bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full mix-blend-multiply filter blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl animate-pulse delay-1000"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-center lg:text-left">
                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-blue-500/20 text-blue-100 text-sm font-medium mb-6">
                        <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                        {{ \Carbon\Carbon::now()->format('Y') }} Academic Year
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">
                        Complete School
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-pink-300">
                            Management
                        </span>
                        <br />Solution
                    </h1>

                    <p class="text-lg text-blue-100 mb-8 max-w-2xl mx-auto lg:mx-0">
                        Streamline your educational institution with our comprehensive management system.
                        From admissions to graduation, manage everything seamlessly.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('frontend.schools') }}"
                           class="group inline-flex items-center justify-center px-8 py-4 bg-white text-blue-600 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            Explore Schools
                        </a>
                        <a href="{{ route('register') }}"
                           class="group inline-flex items-center justify-center px-8 py-4 bg-blue-500 hover:bg-blue-400 text-white font-semibold rounded-xl transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Get Started
                        </a>
                    </div>

                    
                </div>

                <!-- Right Content - School Illustration -->
                <div class="hidden lg:block relative">
                    <div class="relative">
                        <!-- Floating Cards -->
                        <div class="absolute -top-6 -left-6 w-32 h-32 bg-yellow-400 rounded-2xl shadow-2xl animate-float"></div>
                        <div class="absolute -bottom-6 -right-6 w-40 h-40 bg-pink-400 rounded-2xl shadow-2xl animate-float-delayed"></div>

                        <!-- Main Card -->
                        <div class="relative bg-white/10 backdrop-blur-xl rounded-3xl p-6 shadow-2xl border border-white/20">
                            <div class="bg-white rounded-2xl p-8 shadow-xl">
                                <div class="text-center">
                                    <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900">School Management</h3>
                                    <p class="text-gray-500 text-sm mt-2">Complete solution for educational institutions</p>

                                    <div class="grid grid-cols-3 gap-4 mt-6 pt-6 border-t border-gray-100">
                                        <div>
                                            <p class="text-2xl font-bold text-blue-600">{{ $totalSchools ?? 0 }}</p>
                                            <p class="text-xs text-gray-500">Schools</p>
                                        </div>
                                        <div>
                                            <p class="text-2xl font-bold text-green-600">{{ $totalStudents ?? 0 }}</p>
                                            <p class="text-xs text-gray-500">Students</p>
                                        </div>
                                        <div>
                                            <p class="text-2xl font-bold text-purple-600">{{ $totalTeachers ?? 0 }}</p>
                                            <p class="text-xs text-gray-500">Teachers</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 40L60 46.7C120 53.3 240 66.7 360 66.7C480 66.7 600 53.3 720 46.7C840 40 960 40 1080 46.7C1200 53.3 1320 66.7 1380 73.3L1440 80V120H1380C1320 120 1200 120 1080 120H960C840 120 720 120 600 120H480C360 120 240 120 120 120H60L0 120V40Z" fill="white"/>
            </svg>
        </div>
    </section>

    <!-- Quick Stats Bar -->
    <section class="relative bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalSchools ?? 0 }}</p>
                        <p class="text-sm text-gray-500">Total Schools</p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalStudents ?? 0 }}</p>
                        <p class="text-sm text-gray-500">Total Students</p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalTeachers ?? 0 }}</p>
                        <p class="text-sm text-gray-500">Total Teachers</p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $activeUsers ?? 0 }}</p>
                        <p class="text-sm text-gray-500">Active Users</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Schools -->
    @if(isset($featuredSchools) && $featuredSchools->count() > 0)
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-10">
                <div>
                    <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Top Institutions</span>
                    <h2 class="text-3xl font-bold text-gray-900 mt-1">Featured Schools</h2>
                    <p class="text-gray-600 mt-2">Discover the best educational institutions in your area</p>
                </div>
                <a href="{{ route('frontend.schools') }}"
                   class="mt-4 sm:mt-0 inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold transition-colors group">
                    View All Schools
                    <svg class="w-5 h-5 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredSchools as $school)
                    <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
                        <a href="{{ route('frontend.school.detail', $school->id) }}" class="block">
                            <!-- Image Container -->
                            <div class="relative h-52 overflow-hidden">
                                @if($school->logo)
                                    <img src="{{ Storage::url($school->logo) }}"
                                         alt="{{ $school->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                                        <div class="text-center text-white">
                                            <svg class="h-16 w-16 mx-auto opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            <span class="text-sm font-semibold mt-2 block">{{ $school->name }}</span>
                                        </div>
                                    </div>
                                @endif

                                <!-- Badges -->
                                <div class="absolute top-3 right-3 flex flex-col gap-2">
                                    <span class="px-3 py-1 bg-green-500 text-white text-xs font-semibold rounded-full shadow-lg">
                                        Active
                                    </span>
                                    @if($school->featured ?? false)
                                        <span class="px-3 py-1 bg-yellow-500 text-white text-xs font-semibold rounded-full shadow-lg">
                                            Featured
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors line-clamp-1">
                                    {{ $school->name }}
                                </h3>

                                @if($school->address)
                                    <p class="text-sm text-gray-600 mb-3 flex items-start line-clamp-2">
                                        <svg class="h-4 w-4 text-gray-400 mr-1.5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        {{ $school->address }}
                                    </p>
                                @endif

                                <!-- Stats -->
                                <div class="grid grid-cols-3 gap-2 text-center border-t border-gray-100 pt-3">
                                    <div>
                                        <p class="text-sm font-bold text-gray-700">{{ $school->students->count() ?? 0 }}</p>
                                        <p class="text-xs text-gray-500">Students</p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-700">{{ $school->teachers->count() ?? 0 }}</p>
                                        <p class="text-xs text-gray-500">Teachers</p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-700">{{ $school->schoolClasses->count() ?? 0 }}</p>
                                        <p class="text-xs text-gray-500">Classes</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Complete Solution</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-1">Everything You Need for <br>School Management</h2>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Our comprehensive platform streamlines all aspects of educational institution management</p>
            </div>

            <!-- Feature Categories -->
            <div class="space-y-16">
                <!-- Student Management -->
                <div>
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Student Management</h3>
                            <p class="text-gray-500">Complete student lifecycle management</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="p-6 bg-gray-50 rounded-2xl hover:bg-blue-50 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-200 transition-colors">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Admission Management</h4>
                            <p class="text-sm text-gray-600">Online applications and enrollment tracking</p>
                        </div>

                        <div class="p-6 bg-gray-50 rounded-2xl hover:bg-green-50 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-green-200 transition-colors">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Attendance Tracking</h4>
                            <p class="text-sm text-gray-600">Real-time attendance with digital records</p>
                        </div>

                        <div class="p-6 bg-gray-50 rounded-2xl hover:bg-purple-50 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-purple-200 transition-colors">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Performance Tracking</h4>
                            <p class="text-sm text-gray-600">Academic progress monitoring</p>
                        </div>

                        <div class="p-6 bg-gray-50 rounded-2xl hover:bg-yellow-50 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-yellow-200 transition-colors">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Fee Management</h4>
                            <p class="text-sm text-gray-600">Automated fee collection and tracking</p>
                        </div>
                    </div>
                </div>

                <!-- Teacher & Staff Management -->
                <div>
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Teacher & Staff Management</h3>
                            <p class="text-gray-500">Efficient workforce management tools</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="p-6 bg-gray-50 rounded-2xl hover:bg-blue-50 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-200 transition-colors">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Staff Profiles</h4>
                            <p class="text-sm text-gray-600">Complete staff information management</p>
                        </div>

                        <div class="p-6 bg-gray-50 rounded-2xl hover:bg-green-50 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-green-200 transition-colors">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Attendance Management</h4>
                            <p class="text-sm text-gray-600">Staff attendance tracking and leave management</p>
                        </div>

                        <div class="p-6 bg-gray-50 rounded-2xl hover:bg-purple-50 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-purple-200 transition-colors">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Performance Evaluation</h4>
                            <p class="text-sm text-gray-600">Teacher performance tracking and feedback</p>
                        </div>

                        <div class="p-6 bg-gray-50 rounded-2xl hover:bg-yellow-50 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-yellow-200 transition-colors">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Payroll Management</h4>
                            <p class="text-sm text-gray-600">Automated salary processing</p>
                        </div>
                    </div>
                </div>

                <!-- Academic Management -->
                <div>
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Academic Management</h3>
                            <p class="text-gray-500">Comprehensive academic tools and resources</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="p-6 bg-gray-50 rounded-2xl hover:bg-blue-50 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-200 transition-colors">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Course Management</h4>
                            <p class="text-sm text-gray-600">Course creation and curriculum management</p>
                        </div>

                        <div class="p-6 bg-gray-50 rounded-2xl hover:bg-green-50 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-green-200 transition-colors">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Examination Management</h4>
                            <p class="text-sm text-gray-600">Online exams, grading, and results</p>
                        </div>

                        <div class="p-6 bg-gray-50 rounded-2xl hover:bg-purple-50 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-purple-200 transition-colors">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Report Cards</h4>
                            <p class="text-sm text-gray-600">Automated report card generation</p>
                        </div>


                    </div>
                </div>


            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Why Choose Us</span>
                <h2 class="text-3xl font-bold text-gray-900 mt-1">Smart School Management System</h2>
                <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Everything you need to streamline your educational institution</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="group p-6 rounded-2xl bg-white hover:bg-gradient-to-br hover:from-blue-50 hover:to-indigo-50 border border-gray-100 hover:border-blue-200 transition-all duration-300">
                    <div class="w-14 h-14 bg-blue-100 group-hover:bg-blue-200 rounded-2xl flex items-center justify-center mb-4 transition-all duration-300">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Easy to Use</h3>
                    <p class="text-gray-600 text-sm">Intuitive interface for all users</p>
                </div>

                <div class="group p-6 rounded-2xl bg-white hover:bg-gradient-to-br hover:from-green-50 hover:to-emerald-50 border border-gray-100 hover:border-green-200 transition-all duration-300">
                    <div class="w-14 h-14 bg-green-100 group-hover:bg-green-200 rounded-2xl flex items-center justify-center mb-4 transition-all duration-300">
                        <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Secure & Reliable</h3>
                    <p class="text-gray-600 text-sm">Enterprise-grade security</p>
                </div>

                <div class="group p-6 rounded-2xl bg-white hover:bg-gradient-to-br hover:from-purple-50 hover:to-pink-50 border border-gray-100 hover:border-purple-200 transition-all duration-300">
                    <div class="w-14 h-14 bg-purple-100 group-hover:bg-purple-200 rounded-2xl flex items-center justify-center mb-4 transition-all duration-300">
                        <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Real-time Updates</h3>
                    <p class="text-gray-600 text-sm">Live data synchronization</p>
                </div>

                <div class="group p-6 rounded-2xl bg-white hover:bg-gradient-to-br hover:from-orange-50 hover:to-amber-50 border border-gray-100 hover:border-orange-200 transition-all duration-300">
                    <div class="w-14 h-14 bg-orange-100 group-hover:bg-orange-200 rounded-2xl flex items-center justify-center mb-4 transition-all duration-300">
                        <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Scalable Solution</h3>
                    <p class="text-gray-600 text-sm">Grows with your institution</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-20 bg-gradient-to-br from-blue-600 to-indigo-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to Transform Your School Management?</h2>
            <p class="text-xl text-blue-100 mb-10 max-w-3xl mx-auto">
                Join {{ $totalSchools ?? 0 }}+ educational institutions already using our platform
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}"
                   class="inline-flex items-center px-8 py-4 bg-white text-blue-600 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-1">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Get Started Free
                </a>
                <a href="{{ route('frontend.schools') }}"
                   class="inline-flex items-center px-8 py-4 bg-blue-500 hover:bg-blue-400 text-white font-semibold rounded-xl transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-1">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Browse Schools
                </a>
            </div>

            <!-- Trust Indicators -->
            <div class="mt-12 pt-8 border-t border-blue-500/30">
                <p class="text-blue-200 text-sm mb-6">Trusted by educational institutions across Nepal</p>
                <div class="flex flex-wrap justify-center items-center gap-8">
                    <div class="text-white/80 text-sm">🏫 {{ $totalSchools ?? 0 }} Schools</div>
                    <div class="text-white/80 text-sm">👨‍🎓 {{ $totalStudents ?? 0 }} Students</div>
                    <div class="text-white/80 text-sm">👩‍🏫 {{ $totalTeachers ?? 0 }} Teachers</div>
                    <div class="text-white/80 text-sm">👥 {{ $activeUsers ?? 0 }} Active Users</div>
                </div>
            </div>
        </div>
    </section>

    @push('styles')
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }
        .animate-float-delayed {
            animation: float 4s ease-in-out infinite 2s;
        }

        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    @endpush
</x-frontend-layout>
