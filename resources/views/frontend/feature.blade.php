<x-frontend-layout>
    <!-- Features Page Header -->
    <section class="relative bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <svg class="absolute bottom-0 left-0 w-full h-32" viewBox="0 0 1440 320" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 256L48 245.3C96 235 192 213 288 202.7C384 192 480 192 576 202.7C672 213 768 235 864 234.7C960 235 1056 213 1152 197.3C1248 181 1344 171 1392 165.3L1440 160L1440 320L1392 320C1344 320 1248 320 1152 320C1056 320 960 320 864 320C768 320 672 320 576 320C480 320 384 320 288 320C192 320 96 320 48 320L0 320Z" fill="white" fill-opacity="0.2"/>
            </svg>
        </div>
        <div class="container mx-auto px-4 py-20 md:py-28 relative z-10 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight drop-shadow-lg">
                Empower Your <span class="text-yellow-300">School</span> Management
            </h1>
            <p class="text-lg md:text-xl mt-4 max-w-3xl mx-auto text-indigo-100">
                All-in-one platform to streamline administration, enhance learning, and connect your school community.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{route('contact')}}" class="bg-white text-indigo-700 px-8 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition transform duration-200">
                    Contact Us
                </a>
                <a href="#" class="border-2 border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-indigo-700 transition duration-200">
                    View Demo
                </a>
            </div>
        </div>
    </section>

    <!-- Features Grid Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800">All Features at a Glance</h2>
                <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Designed to simplify every aspect of school administration, teaching, and parent communication.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature Card 1 -->
                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition duration-300 border border-gray-100 hover:border-indigo-200 group">
                    <div class="w-14 h-14 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-700 mb-5 group-hover:bg-indigo-600 group-hover:text-white transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Student Management</h3>
                    <p class="text-gray-600 leading-relaxed">Complete student profiles, enrollment, attendance tracking, and academic history in one place.</p>
                    <a href="#" class="inline-flex items-center text-indigo-600 font-medium mt-4 hover:text-indigo-800">
                        Learn More
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>



                <!-- Feature Card 3 -->
                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition duration-300 border border-gray-100 hover:border-indigo-200 group">
                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center text-green-700 mb-5 group-hover:bg-green-600 group-hover:text-white transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Exams &amp; Grades</h3>
                    <p class="text-gray-600 leading-relaxed">Manage examinations, generate report cards, track grades, and provide real-time progress insights.</p>
                    <a href="#" class="inline-flex items-center text-green-600 font-medium mt-4 hover:text-green-800">
                        Learn More
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>

                <!-- Feature Card 4 -->
                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition duration-300 border border-gray-100 hover:border-indigo-200 group">
                    <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center text-yellow-700 mb-5 group-hover:bg-yellow-600 group-hover:text-white transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Teacher &amp; Staff</h3>
                    <p class="text-gray-600 leading-relaxed">Comprehensive profiles, attendance, leave management, and performance evaluation for staff.</p>
                    <a href="#" class="inline-flex items-center text-yellow-600 font-medium mt-4 hover:text-yellow-800">
                        Learn More
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>

                <!-- Feature Card 5 -->
                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition duration-300 border border-gray-100 hover:border-indigo-200 group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center text-blue-700 mb-5 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Parent Communication</h3>
                    <p class="text-gray-600 leading-relaxed">Keep parents informed with instant messages, announcements, progress reports, and alerts.</p>
                    <a href="#" class="inline-flex items-center text-blue-600 font-medium mt-4 hover:text-blue-800">
                        Learn More
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>

                <!-- Feature Card 6 -->
                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition duration-300 border border-gray-100 hover:border-indigo-200 group">
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center text-purple-700 mb-5 group-hover:bg-purple-600 group-hover:text-white transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Fee &amp; Finance</h3>
                    <p class="text-gray-600 leading-relaxed">Streamline fee collection, generate invoices, track payments, and manage financial reports.</p>
                    <a href="#" class="inline-flex items-center text-purple-600 font-medium mt-4 hover:text-purple-800">
                        Learn More
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional Features / CTA Banner -->
    <section class="py-16 bg-indigo-700 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold">Ready to Transform Your School?</h2>
            <p class="text-indigo-200 mt-2 text-lg max-w-2xl mx-auto">Join thousands of schools using our platform to manage operations efficiently and improve learning outcomes.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="#" class="bg-white text-indigo-700 px-10 py-4 rounded-full font-bold shadow-lg hover:shadow-2xl hover:scale-105 transition transform duration-200">
                    Start 14-Day Free Trial
                </a>
                <a href="{{route('contact')}}" class="border-2 border-white text-white px-10 py-4 rounded-full font-bold hover:bg-white hover:text-indigo-700 transition duration-200">
                    Contact Sales
                </a>
            </div>
        </div>
    </section>

</x-frontend-layout>
