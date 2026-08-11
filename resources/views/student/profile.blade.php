<x-layouts.student title="Profile">

<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50/30 to-purple-50/20 p-6">

    <!-- Header -->
    <div class="mb-8 flex flex-col gap-4 rounded-3xl bg-white/70 p-6 shadow-lg backdrop-blur-sm md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="flex items-center gap-3 text-3xl font-bold text-gray-800">
                <span class="inline-block h-10 w-1 rounded-full bg-gradient-to-b from-indigo-600 to-purple-600"></span>
                My Profile
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
                Manage your personal and academic information
            </p>
        </div>
    </div>

    <!-- Profile + Personal -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        <!-- Profile Card -->
        <div class="group relative overflow-hidden rounded-3xl border-0 bg-white p-6 shadow-lg shadow-indigo-100/50 transition-all duration-300 hover:shadow-xl hover:shadow-indigo-200/50">

            <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-gradient-to-br from-indigo-100/30 to-purple-100/30 blur-2xl"></div>

            <div class="relative flex flex-col items-center">

                <form
                    action="{{ route('student.profile.photo.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="profilePhotoForm"
                >
                    @csrf
                    @method('PATCH')

                    <label
                        for="profile_photo"
                        class="group/photo relative block h-32 w-32 cursor-pointer overflow-hidden rounded-full border-4 border-white shadow-xl shadow-indigo-200/50 ring-2 ring-indigo-100 transition-all duration-300 hover:ring-4 hover:ring-indigo-300"
                    >

                        @if($student->user->profile_photo)
                            <img
                                src="{{ asset('storage/' . $student->user->profile_photo) }}"
                                alt="{{ $student->user->name }}"
                                class="h-full w-full object-cover transition-transform duration-300 group-hover/photo:scale-110"
                            >
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-indigo-100 to-purple-100 text-4xl font-bold text-indigo-700">
                                {{ strtoupper(substr($student->user->name, 0, 1)) }}
                            </div>
                        @endif

                        <span class="absolute bottom-1 right-1 block h-4 w-4 rounded-full bg-emerald-400 ring-2 ring-white"></span>

                        <div class="absolute inset-0 flex items-center justify-center bg-black/60 opacity-0 transition-opacity duration-300 group-hover/photo:opacity-100">
                            <div class="text-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h2l2-3h10l2 3h2a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z" />
                                    <circle cx="12" cy="13" r="3" />
                                </svg>
                                <span class="mt-1 block text-xs font-medium">Change Photo</span>
                            </div>
                        </div>

                        <input
                            type="file"
                            name="profile_photo"
                            id="profile_photo"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                            class="hidden"
                            onchange="document.getElementById('profilePhotoForm').submit()"
                        >
                    </label>
                </form>

                <h2 class="mt-5 text-2xl font-bold text-gray-900">
                    {{$student->user->name}}
                </h2>

                <span class="mt-1 inline-flex items-center rounded-full bg-gradient-to-r from-indigo-50 to-purple-50 px-4 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-indigo-500 mr-1.5"></span>
                    Student
                </span>

                <div class="mt-5 w-full rounded-2xl bg-gradient-to-br from-indigo-50/50 to-purple-50/50 px-5 py-4 text-center shadow-inner">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Admission Number</p>
                    <p class="mt-1 text-lg font-bold text-indigo-700">{{$student->admission_no ?? 'N/A'}}</p>
                </div>

                <div class="mt-4 grid w-full grid-cols-2 gap-2">
                    <div class="rounded-xl bg-gray-50 p-2 text-center">
                        <p class="text-xs text-gray-500">Class</p>
                        <p class="text-sm font-semibold text-gray-800">{{$enrollment?->section?->schoolclass?->name ?? 'N/A'}}</p>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-2 text-center">
                        <p class="text-xs text-gray-500">Roll No</p>
                        <p class="text-sm font-semibold text-gray-800">{{$enrollment?->roll_no ?? 'N/A'}}</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Personal Information -->
        <div class="rounded-3xl border-0 bg-white p-6 shadow-lg shadow-indigo-100/50 lg:col-span-2">

            <h3 class="mb-6 flex items-center gap-3 text-lg font-bold text-gray-900">
                <span class="inline-block h-7 w-1 rounded-full bg-gradient-to-b from-indigo-600 to-purple-600"></span>
                Personal Information
                <span class="ml-auto text-xs font-normal text-gray-400">Last updated: {{ now()->format('M d, Y') }}</span>
            </h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                <div class="rounded-xl bg-gradient-to-br from-gray-50 to-indigo-50/30 p-4 transition-all duration-200 hover:shadow-md">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Full Name
                    </p>
                    <p class="mt-1 font-semibold text-gray-800">{{$student->user->name}}</p>
                </div>

                <div class="rounded-xl bg-gradient-to-br from-gray-50 to-indigo-50/30 p-4 transition-all duration-200 hover:shadow-md">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        Email
                    </p>
                    <p class="mt-1 font-semibold text-gray-800">{{$student->user->email}}</p>
                </div>

                <div class="rounded-xl bg-gradient-to-br from-gray-50 to-indigo-50/30 p-4 transition-all duration-200 hover:shadow-md">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Gender
                    </p>
                    <p class="mt-1 font-semibold text-gray-800">
                        <span class="inline-flex items-center rounded-full bg-indigo-100 px-3 py-0.5 text-sm text-indigo-700">
                            {{$student->gender ?? 'Not specified'}}
                        </span>
                    </p>
                </div>

                <div class="rounded-xl bg-gradient-to-br from-gray-50 to-indigo-50/30 p-4 transition-all duration-200 hover:shadow-md">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Date of Birth
                    </p>
                    <p class="mt-1 font-semibold text-gray-800">{{$student->dob ?? 'N/A'}}</p>
                </div>

                <div class="rounded-xl bg-gradient-to-br from-gray-50 to-indigo-50/30 p-4 transition-all duration-200 hover:shadow-md md:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Address
                    </p>
                    <p class="mt-1 font-semibold text-gray-800">{{$student->address ?? 'Not provided'}}</p>
                </div>

            </div>
        </div>
    </div>

    <!-- Academic Information -->
    <div class="mt-6 rounded-3xl border-0 bg-white p-6 shadow-lg shadow-indigo-100/50">

        <h3 class="mb-6 flex items-center gap-3 text-lg font-bold text-gray-900">
            <span class="inline-block h-7 w-1 rounded-full bg-gradient-to-b from-emerald-500 to-teal-500"></span>
            Academic Information
            <span class="ml-auto text-xs font-normal text-gray-400">
                <span class="inline-block h-2 w-2 rounded-full bg-emerald-400 mr-1"></span>
                {{$enrollment?->academicYear?->name ?? 'Not enrolled'}}
            </span>
        </h3>

        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">

            <div class="group rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50/50 p-5 text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md">
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-xs font-medium uppercase tracking-wider text-emerald-600">Academic Year</p>
                <p class="mt-1 text-sm font-bold text-gray-800">{{$enrollment?->academicYear?->name ?? 'N/A'}}</p>
            </div>

            <div class="group rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50/50 p-5 text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md">
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <p class="text-xs font-medium uppercase tracking-wider text-blue-600">Class</p>
                <p class="mt-1 text-sm font-bold text-gray-800">{{$enrollment?->section?->schoolclass?->name ?? 'N/A'}}</p>
            </div>

            <div class="group rounded-2xl bg-gradient-to-br from-purple-50 to-pink-50/50 p-5 text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md">
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-purple-100 text-purple-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <p class="text-xs font-medium uppercase tracking-wider text-purple-600">Section</p>
                <p class="mt-1 text-sm font-bold text-gray-800">{{$enrollment?->section?->name ?? 'N/A'}}</p>
            </div>

            <div class="group rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50/50 p-5 text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md">
                <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-amber-100 text-amber-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-xs font-medium uppercase tracking-wider text-amber-600">Roll No</p>
                <p class="mt-1 text-sm font-bold text-gray-800">{{$enrollment?->roll_no ?? 'N/A'}}</p>
            </div>

        </div>
    </div>

    <!-- Guardian Information -->
    <div class="mt-6 rounded-3xl border-0 bg-white p-6 shadow-lg shadow-indigo-100/50">

        <h3 class="mb-6 flex items-center gap-3 text-lg font-bold text-gray-900">
            <span class="inline-block h-7 w-1 rounded-full bg-gradient-to-b from-rose-500 to-pink-500"></span>
            Guardian Information
        </h3>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div class="rounded-xl bg-gradient-to-br from-rose-50 to-pink-50/50 p-4 transition-all duration-200 hover:shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="inline h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Guardian Name
                </p>
                <p class="mt-1 font-semibold text-gray-800">{{$student->guardian_name ?? 'N/A'}}</p>
            </div>

            <div class="rounded-xl bg-gradient-to-br from-rose-50 to-pink-50/50 p-4 transition-all duration-200 hover:shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="inline h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    Guardian Phone
                </p>
                <p class="mt-1 font-semibold text-gray-800">{{$student->guardian_contact ?? 'N/A'}}</p>
            </div>


        </div>
    </div>

    <!-- Change Password - Enhanced Design -->
    <div class="mt-6 rounded-3xl border-0 bg-white p-6 shadow-lg shadow-indigo-100/50"
         x-data="{ showPassword: false }">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-500 shadow-lg shadow-indigo-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Security Settings</h3>
                    <p class="text-sm text-gray-500">Update your password to keep your account secure</p>
                </div>
            </div>


        </div>

        <!-- Password Form -->
        <div x-show="showPassword" x-transition:enter.duration.300ms x-transition:leave.duration.200ms class="mt-6 border-t border-gray-100 pt-6">

            <!-- Security Tips -->
            <div class="mb-6 rounded-xl bg-amber-50 border border-amber-200 p-4">
                <div class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-amber-800">Password Requirements:</p>
                        <ul class="mt-1 text-xs text-amber-700 space-y-0.5">
                            <li>• Minimum 8 characters long</li>
                            <li>• Include at least one uppercase and lowercase letter</li>
                            <li>• Include at least one number or special character</li>
                        </ul>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('student.password.update') }}">
                @csrf
                @method('PATCH')

                <div class="grid gap-5 md:grid-cols-2">

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Current Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input
                                type="password"
                                name="current_password"
                                class="w-full rounded-2xl border border-gray-200 pl-11 pr-4 py-3.5 transition-all duration-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none"
                                placeholder="Enter your current password"
                            >
                        </div>
                        @error('current_password')
                            <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            New Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                            </div>
                            <input
                                type="password"
                                name="password"
                                class="w-full rounded-2xl border border-gray-200 pl-11 pr-4 py-3.5 transition-all duration-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none"
                                placeholder="Enter new password"
                            >
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Confirm Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <input
                                type="password"
                                name="password_confirmation"
                                class="w-full rounded-2xl border border-gray-200 pl-11 pr-4 py-3.5 transition-all duration-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none"
                                placeholder="Confirm your new password"
                            >
                        </div>
                    </div>

                    <div class="md:col-span-2 flex justify-end pt-2">
                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-indigo-600 to-indigo-700 px-8 py-3.5 text-sm font-medium text-white shadow-lg shadow-indigo-200 transition-all duration-300 hover:scale-[1.02] hover:shadow-indigo-300 active:scale-95"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Update Password
                        </button>
                    </div>

                </div>
            </form>

        </div>

    </div>

</div>

</x-layouts.student>
