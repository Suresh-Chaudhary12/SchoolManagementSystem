<x-frontend-layout>
    <!-- Hero Section with Enhanced Visuals -->
    <section class="relative bg-gradient-to-br from-blue-900 via-indigo-800 to-purple-900 text-white overflow-hidden">
        <!-- Animated background shapes -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 left-0 w-96 h-96 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl animate-pulse delay-1000"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-6 py-24 lg:py-32">
            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <div class="space-y-8">
                    <span class="inline-block bg-white/20 backdrop-blur-sm px-5 py-2 rounded-full text-sm font-semibold tracking-wider border border-white/30 shadow-lg">
                        🚀 Smart School Management System
                    </span>

                    <h1 class="text-5xl lg:text-6xl font-bold leading-tight bg-clip-text text-transparent bg-gradient-to-r from-white to-blue-200">
                        Empowering Education <br>Through Technology
                    </h1>

                    <p class="text-lg lg:text-xl text-gray-200 max-w-lg leading-relaxed">
                        Streamline students, teachers, attendance, examinations,
                        fees, and communication in one unified, modern platform.
                    </p>

                    <div class="flex flex-wrap gap-4 pt-4">
                        <a href="{{ route('login') }}"
                            class="group relative px-8 py-4 bg-white text-blue-700 rounded-xl font-bold shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 overflow-hidden">
                            <span class="relative z-10">Login</span>
                            <span class="absolute inset-0 bg-gradient-to-r from-blue-50 to-purple-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                        </a>

                        <a href="{{ route('register') }}"
                            class="group px-8 py-4 border-2 border-white/80 text-white rounded-xl font-bold hover:bg-white hover:text-blue-700 transition-all duration-300 hover:-translate-y-1 shadow-lg backdrop-blur-sm">
                            Student Registration
                            <span class="inline-block ml-2 group-hover:translate-x-1 transition-transform">→</span>
                        </a>
                    </div>

                    <!-- Trust badges -->
                    <div class="flex items-center gap-6 pt-4">
                        <div class="flex -space-x-2">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-yellow-400 to-orange-400 border-2 border-white flex items-center justify-center text-sm font-bold">📚</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-400 to-emerald-400 border-2 border-white flex items-center justify-center text-sm font-bold">🎯</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-400 to-rose-400 border-2 border-white flex items-center justify-center text-sm font-bold">⭐</div>
                        </div>
                        <span class="text-sm text-blue-100">Trusted by 500+ schools</span>
                    </div>
                </div>

                <div class="hidden lg:flex justify-center relative">
                    <div class="relative group">
                        <div class="absolute -inset-4 bg-gradient-to-r from-blue-500 to-purple-500 rounded-2xl blur-2xl opacity-40 group-hover:opacity-60 transition-opacity duration-500"></div>
                        <img src="{{ asset('images/homeimage.jpg') }}"
                            class="relative rounded-2xl shadow-2xl w-full h-auto object-cover transform group-hover:scale-[1.02] transition-transform duration-500"
                            alt="School">
                        <div class="absolute bottom-4 left-4 bg-black/60 backdrop-blur-sm px-4 py-2 rounded-lg border border-white/20">
                            <span class="text-white text-sm font-semibold">📸 Modern Learning Environment</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Wave separator -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
                <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 70C840 80 960 100 1080 105C1200 110 1320 110 1380 110L1440 110V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="white"/>
            </svg>
        </div>
    </section>

    <!-- Statistics with Gradient Cards -->
    <section class="bg-white py-16 relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 lg:gap-8">

                <div class="group relative bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8 text-center shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 overflow-hidden">
                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
                    <h2 class="text-4xl lg:text-5xl font-bold text-white">1000+</h2>
                    <p class="mt-2 text-blue-100 font-medium">Students</p>
                    <div class="mt-3 w-12 h-1 bg-white/50 mx-auto rounded-full"></div>
                </div>

                <div class="group relative bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-8 text-center shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 overflow-hidden">
                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
                    <h2 class="text-4xl lg:text-5xl font-bold text-white">80+</h2>
                    <p class="mt-2 text-green-100 font-medium">Teachers</p>
                    <div class="mt-3 w-12 h-1 bg-white/50 mx-auto rounded-full"></div>
                </div>

                <div class="group relative bg-gradient-to-br from-purple-500 to-violet-600 rounded-2xl p-8 text-center shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 overflow-hidden">
                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
                    <h2 class="text-4xl lg:text-5xl font-bold text-white">30+</h2>
                    <p class="mt-2 text-purple-100 font-medium">Classes</p>
                    <div class="mt-3 w-12 h-1 bg-white/50 mx-auto rounded-full"></div>
                </div>

                <div class="group relative bg-gradient-to-br from-orange-500 to-amber-600 rounded-2xl p-8 text-center shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 overflow-hidden">
                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
                    <h2 class="text-4xl lg:text-5xl font-bold text-white">98%</h2>
                    <p class="mt-2 text-orange-100 font-medium">Success Rate</p>
                    <div class="mt-3 w-12 h-1 bg-white/50 mx-auto rounded-full"></div>
                </div>

            </div>
        </div>
    </section>

    <!-- Features with Modern Cards -->
    <section class="py-20 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-16">
                <span class="inline-block bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-sm font-semibold tracking-wider">✨ Features</span>
                <h2 class="text-4xl lg:text-5xl font-bold mt-4 bg-clip-text text-transparent bg-gradient-to-r from-blue-700 to-purple-700">
                    System Features
                </h2>
                <p class="text-gray-600 mt-4 text-lg max-w-2xl mx-auto">
                    Everything your school needs in one place.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-3 border border-gray-100 hover:border-blue-200 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full -translate-y-16 translate-x-16 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative">
                        <div class="text-6xl mb-4 transform group-hover:scale-110 transition-transform duration-300">🎓</div>
                        <h3 class="text-2xl font-bold text-gray-800 group-hover:text-blue-700 transition-colors">Student Management</h3>
                        <p class="text-gray-600 mt-3 leading-relaxed">Admission, enrollment, attendance tracking and academic history in one place.</p>
                        <div class="mt-4 w-12 h-1 bg-blue-500 rounded-full group-hover:w-20 transition-all duration-300"></div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-3 border border-gray-100 hover:border-green-200 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-100 to-emerald-100 rounded-full -translate-y-16 translate-x-16 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative">
                        <div class="text-6xl mb-4 transform group-hover:scale-110 transition-transform duration-300">👨‍🏫</div>
                        <h3 class="text-2xl font-bold text-gray-800 group-hover:text-green-700 transition-colors">Teacher Management</h3>
                        <p class="text-gray-600 mt-3 leading-relaxed">Teacher profiles, subject assignments, schedules and performance tracking.</p>
                        <div class="mt-4 w-12 h-1 bg-green-500 rounded-full group-hover:w-20 transition-all duration-300"></div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-3 border border-gray-100 hover:border-purple-200 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-100 to-violet-100 rounded-full -translate-y-16 translate-x-16 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative">
                        <div class="text-6xl mb-4 transform group-hover:scale-110 transition-transform duration-300">📅</div>
                        <h3 class="text-2xl font-bold text-gray-800 group-hover:text-purple-700 transition-colors">Attendance</h3>
                        <p class="text-gray-600 mt-3 leading-relaxed">Daily attendance tracking with detailed reports and analytics.</p>
                        <div class="mt-4 w-12 h-1 bg-purple-500 rounded-full group-hover:w-20 transition-all duration-300"></div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-3 border border-gray-100 hover:border-orange-200 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-100 to-amber-100 rounded-full -translate-y-16 translate-x-16 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative">
                        <div class="text-6xl mb-4 transform group-hover:scale-110 transition-transform duration-300">📝</div>
                        <h3 class="text-2xl font-bold text-gray-800 group-hover:text-orange-700 transition-colors">Examination</h3>
                        <p class="text-gray-600 mt-3 leading-relaxed">Exams, marks, grades and comprehensive report cards.</p>
                        <div class="mt-4 w-12 h-1 bg-orange-500 rounded-full group-hover:w-20 transition-all duration-300"></div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-3 border border-gray-100 hover:border-rose-200 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-rose-100 to-pink-100 rounded-full -translate-y-16 translate-x-16 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative">
                        <div class="text-6xl mb-4 transform group-hover:scale-110 transition-transform duration-300">💰</div>
                        <h3 class="text-2xl font-bold text-gray-800 group-hover:text-rose-700 transition-colors">Fee Management</h3>
                        <p class="text-gray-600 mt-3 leading-relaxed">Fee collection, digital receipts and online payment support.</p>
                        <div class="mt-4 w-12 h-1 bg-rose-500 rounded-full group-hover:w-20 transition-all duration-300"></div>
                    </div>
                </div>

                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-3 border border-gray-100 hover:border-cyan-200 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-cyan-100 to-sky-100 rounded-full -translate-y-16 translate-x-16 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative">
                        <div class="text-6xl mb-4 transform group-hover:scale-110 transition-transform duration-300">📢</div>
                        <h3 class="text-2xl font-bold text-gray-800 group-hover:text-cyan-700 transition-colors">Notices</h3>
                        <p class="text-gray-600 mt-3 leading-relaxed">Publish school announcements for students, teachers and parents.</p>
                        <div class="mt-4 w-12 h-1 bg-cyan-500 rounded-full group-hover:w-20 transition-all duration-300"></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Why Choose with Enhanced Design -->
    <section class="py-20 bg-white relative">
        <div class="absolute inset-0 bg-grid-pattern opacity-5"></div>
        <div class="max-w-7xl mx-auto px-6 relative">

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <div class="relative group">
                    <div class="absolute -inset-4 bg-gradient-to-r from-blue-500 to-purple-500 rounded-3xl blur-2xl opacity-20 group-hover:opacity-40 transition-opacity duration-500"></div>
                    <img src="{{ asset('images/image2.jpg') }}"
                        class="relative rounded-3xl shadow-2xl w-full h-auto object-cover transform group-hover:scale-[1.02] transition-transform duration-500"
                        alt="School management">
                    <div class="absolute bottom-6 left-6 bg-black/70 backdrop-blur-sm px-5 py-3 rounded-xl border border-white/20">
                        <span class="text-white font-semibold flex items-center gap-2">
                            <span class="text-yellow-400">⭐</span> Trusted Platform
                        </span>
                    </div>
                </div>

                <div>
                    <span class="inline-block bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-sm font-semibold tracking-wider">💡 Why Choose</span>
                    <h2 class="text-4xl lg:text-5xl font-bold mt-4 leading-tight">
                        Why Our <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-700 to-purple-700">School Management</span> System?
                    </h2>

                    <div class="mt-8 space-y-5">
                        <div class="flex items-start gap-4 group p-4 rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-xl group-hover:bg-green-200 transition-colors flex-shrink-0">✅</div>
                            <div>
                                <h4 class="font-bold text-gray-800">Secure Role-Based Login</h4>
                                <p class="text-gray-600 text-sm">Admin, Teacher & Student dashboards with permission control</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 group p-4 rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-xl group-hover:bg-blue-200 transition-colors flex-shrink-0">🔐</div>
                            <div>
                                <h4 class="font-bold text-gray-800">Admin, Teacher & Student Dashboards</h4>
                                <p class="text-gray-600 text-sm">Dedicated interfaces for each role with relevant features</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 group p-4 rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center text-xl group-hover:bg-purple-200 transition-colors flex-shrink-0">📋</div>
                            <div>
                                <h4 class="font-bold text-gray-800">Online Admission System</h4>
                                <p class="text-gray-600 text-sm">Digital application, document upload and enrollment process</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 group p-4 rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center text-xl group-hover:bg-orange-200 transition-colors flex-shrink-0">📊</div>
                            <div>
                                <h4 class="font-bold text-gray-800">Attendance & Examination Management</h4>
                                <p class="text-gray-600 text-sm">Track presence and academic performance seamlessly</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 group p-4 rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-rose-100 rounded-full flex items-center justify-center text-xl group-hover:bg-rose-200 transition-colors flex-shrink-0">💳</div>
                            <div>
                                <h4 class="font-bold text-gray-800">Fee Collection & Payment Records</h4>
                                <p class="text-gray-600 text-sm">Track payments, generate invoices and manage finances</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 group p-4 rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-cyan-100 rounded-full flex items-center justify-center text-xl group-hover:bg-cyan-200 transition-colors flex-shrink-0">📱</div>
                            <div>
                                <h4 class="font-bold text-gray-800">Modern Responsive Design</h4>
                                <p class="text-gray-600 text-sm">Accessible on any device with beautiful UI/UX</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA with Animated Gradient -->
    <section class="relative py-24 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-700 via-indigo-700 to-purple-700"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
        <!-- Animated circles -->
        <div class="absolute top-0 left-0 w-64 h-64 bg-blue-400 rounded-full mix-blend-overlay filter blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-purple-400 rounded-full mix-blend-overlay filter blur-3xl animate-pulse delay-700"></div>

        <div class="relative max-w-5xl mx-auto text-center px-6">

            <span class="inline-block bg-white/20 backdrop-blur-sm px-5 py-2 rounded-full text-sm font-semibold text-white border border-white/20 mb-6">
                🚀 Get Started Today
            </span>

            <h2 class="text-4xl lg:text-6xl font-bold text-white leading-tight">
                Ready to Digitize Your School?
            </h2>

            <p class="mt-6 text-lg lg:text-xl text-blue-100 max-w-2xl mx-auto leading-relaxed">
                Manage every academic activity from a single, secure and
                easy-to-use platform. Join the digital revolution in education.
            </p>

            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="{{ route('login') }}"
                    class="group relative px-10 py-4 bg-white text-blue-700 rounded-2xl font-bold shadow-2xl hover:shadow-3xl transition-all duration-300 hover:-translate-y-1 overflow-hidden">
                    <span class="relative z-10">Get Started Now</span>
                    <span class="absolute inset-0 bg-gradient-to-r from-gray-100 to-blue-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                </a>

                <a href="{{ route('register') }}"
                    class="group px-10 py-4 border-2 border-white/80 text-white rounded-2xl font-bold hover:bg-white hover:text-blue-700 transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm">
                    Create Account
                    <span class="inline-block ml-2 group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <div class="mt-8 flex justify-center gap-8 text-white/80 text-sm">
                <span>✅ No credit card required</span>
                <span>✅ Free trial available</span>
                <span>✅ 24/7 support</span>
            </div>
        </div>
    </section>
</x-frontend-layout>
