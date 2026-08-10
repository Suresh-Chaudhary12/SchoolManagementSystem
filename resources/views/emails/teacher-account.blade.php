
    <div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Header Section -->
                <div class="bg-gradient-to-r from-green-600 to-teal-600 px-6 py-10 sm:px-10 text-center">
                    <div class="text-5xl mb-3">👨‍🏫</div>
                    <h1 class="text-3xl font-bold text-white sm:text-4xl">
                        Welcome to School Management System
                    </h1>
                    <p class="text-green-100 mt-2 text-sm sm:text-base">
                        Your teacher account has been created successfully
                    </p>
                </div>

                <!-- Content Section -->
                <div class="px-6 py-8 sm:px-10 sm:py-10">
                    <!-- Greeting -->
                    <div class="mb-6">
                        <h2 class="text-2xl font-semibold text-gray-800">
                            Hello <span class="text-green-600">{{ $name }}</span> 👋
                        </h2>
                    </div>

                    <!-- Message -->
                    <div class="space-y-4 text-gray-600 text-base leading-relaxed">
                        <p>
                            We are pleased to inform you that your <strong class="text-green-600">teacher account</strong>
                            has been created successfully in the School Management System.
                        </p>
                        <p>
                            You now have access to the teacher dashboard where you can manage your classes,
                            view student information, and perform various teaching-related tasks.
                        </p>
                        <p>
                            Please find your login credentials below:
                        </p>
                    </div>

                    <!-- Credentials Box -->
                    <div class="mt-6 bg-gray-50 border-l-4 border-green-500 rounded-r-lg p-5">
                        <div class="space-y-3">
                            <div class="flex items-start sm:items-center">
                                <span class="text-gray-700 font-medium min-w-[80px]">📧 Email:</span>
                                <span class="text-gray-800 font-mono text-sm sm:text-base break-all">
                                    {{ $email }}
                                </span>
                            </div>
                            <div class="flex items-start sm:items-center">
                                <span class="text-gray-700 font-medium min-w-[80px]">🔑 Password:</span>
                                <span class="bg-gray-200 px-3 py-1 rounded-md font-mono font-semibold text-green-600 text-sm sm:text-base tracking-wider">
                                    {{ $password }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Security Note -->
                    <div class="mt-5 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-start">
                            <span class="text-yellow-600 text-xl mr-3">⚠️</span>
                            <div>
                                <p class="text-sm text-yellow-800 font-medium">Important Security Note</p>
                                <p class="text-sm text-yellow-700">
                                    For security reasons, we highly recommend changing your password
                                    after your first login.
                                </p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-8 border-t-2 border-dashed border-gray-200">

                    <!-- Login Button -->
                    <div class="text-center">
                        <a
                            href="{{ $loginUrl }}"
                            class="inline-flex items-center px-8 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5"
                        >
                            <span class="mr-2">🔐</span>
                            Login to Your Account
                        </a>

                        <div class="mt-4 text-sm text-gray-500">
                            <span>Or copy this link:</span>
                            <a href="{{ $loginUrl }}" class="text-green-600 hover:text-green-800 font-medium hover:underline block sm:inline">
                                {{ $loginUrl }}
                            </a>
                        </div>
                    </div>

                    <hr class="my-8 border-t-2 border-dashed border-gray-200">

                    <!-- What You Can Do -->
                    <div class="bg-blue-50 border-l-4 border-blue-500 rounded-r-lg p-5">
                        <div class="flex items-start">
                            <span class="text-blue-600 text-xl mr-3">📚</span>
                            <div>
                                <p class="text-gray-800 font-semibold mb-2">As a teacher, you can:</p>
                                <ul class="space-y-1 text-gray-600 text-sm list-disc list-inside">
                                    <li>Manage your classes and subjects</li>
                                    <li>View and manage student information</li>
                                    <li>Create and grade assignments</li>
                                    <li>Record attendance</li>
                                    <li>Generate reports and results</li>
                                    <li>Communicate with students and parents</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Support Section -->
                    <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <div class="flex items-start">
                            <span class="text-gray-600 text-xl mr-3">💡</span>
                            <div>
                                <p class="text-sm text-gray-700 font-medium">Need help getting started?</p>
                                <p class="text-sm text-gray-600 mt-1">
                                    If you have any questions or need assistance, please contact the system administrator or
                                    refer to the teacher documentation.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Section -->
                <div class="bg-gray-50 px-6 py-5 sm:px-10 border-t border-gray-200">
                    <div class="text-center text-sm text-gray-500 space-y-1">
                        <p>© {{ date('Y') }} School Management System. All rights reserved.</p>
                        <p>
                            Need help?
                            <a href="#" class="text-green-600 hover:text-green-800 font-medium hover:underline">
                                Contact Support
                            </a>
                        </p>
                        <p class="text-xs text-gray-400">
                            This is an automated message, please do not reply to this email.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer Note -->
            <div class="mt-6 text-center text-xs text-gray-400">
                <p>This email was sent to {{ $email }}</p>
            </div>
        </div>
    </div>

