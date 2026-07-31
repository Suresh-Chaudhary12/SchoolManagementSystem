
    <div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-6 py-10 text-center">
                    <div class="text-5xl mb-3">📋</div>
                    <h1 class="text-3xl font-bold text-white">New Admission Request</h1>
                    <p class="text-blue-100 mt-2">A new student has submitted an admission request</p>
                </div>

                <!-- Content -->
                <div class="px-6 py-8">
                    <div class="bg-gray-50 rounded-xl p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Student Information</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-white rounded-lg p-4 shadow-sm">
                                <p class="text-xs text-gray-500 uppercase">Full Name</p>
                                <p class="text-gray-800 font-semibold">{{ $name }}</p>
                            </div>

                            <div class="bg-white rounded-lg p-4 shadow-sm">
                                <p class="text-xs text-gray-500 uppercase">Email Address</p>
                                <p class="text-gray-800 font-medium">{{ $email }}</p>
                            </div>

                            <div class="bg-white rounded-lg p-4 shadow-sm">
                                <p class="text-xs text-gray-500 uppercase">Gender</p>
                                <p class="text-gray-800 font-medium">{{ ucfirst($gender) }}</p>
                            </div>

                            <div class="bg-white rounded-lg p-4 shadow-sm">
                                <p class="text-xs text-gray-500 uppercase">Date of Birth</p>
                                <p class="text-gray-800 font-medium">{{ \Carbon\Carbon::parse($dob)->format('F j, Y') }}</p>
                            </div>

                            <div class="bg-white rounded-lg p-4 shadow-sm md:col-span-2">
                                <p class="text-xs text-gray-500 uppercase">Address</p>
                                <p class="text-gray-800 font-medium">{{ $address }}</p>
                            </div>

                            <div class="bg-white rounded-lg p-4 shadow-sm">
                                <p class="text-xs text-gray-500 uppercase">Guardian Name</p>
                                <p class="text-gray-800 font-medium">{{ $guardian_name }}</p>
                            </div>

                            <div class="bg-white rounded-lg p-4 shadow-sm">
                                <p class="text-xs text-gray-500 uppercase">Guardian Contact</p>
                                <p class="text-gray-800 font-medium">{{ $guardian_contact }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <span class="text-blue-600 text-xl mr-3">ℹ️</span>
                            <div>
                                <p class="text-sm text-gray-700">Submitted on: {{ $created_at->format('F j, Y, g:i A') }}</p>
                            </div>
                        </div>
                    </div>


                </div>

                <!-- Footer -->
                <div class="bg-gray-50 px-6 py-5 border-t border-gray-200 text-center text-sm text-gray-500">
                    <p>This is an automated notification for new admission requests.</p>
                </div>
            </div>
        </div>
    </div>

