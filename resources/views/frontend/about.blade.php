<x-frontend-layout>

    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-br from-slate-900 via-indigo-950 to-purple-950 text-white overflow-hidden">
        <!-- Animated background shapes -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-400 rounded-full mix-blend-multiply filter blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl animate-pulse delay-1000"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
            <div class="text-center max-w-3xl mx-auto">
                <span class="inline-block bg-white/10 backdrop-blur-sm px-5 py-2 rounded-full text-sm font-semibold text-indigo-300 border border-white/10 mb-6">
                    <span class="text-indigo-400">✦</span> About Us
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight">
                    Empowering Education
                    <span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">Through Technology</span>
                </h1>
                <p class="mt-6 text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
                    We are dedicated to transforming educational institutions with modern,
                    efficient, and user-friendly school management solutions.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="#mission" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-xl font-semibold text-white shadow-lg shadow-indigo-500/20 transition-all duration-200 hover:scale-105">
                        Our Mission
                    </a>
                    <a href="#contact" class="px-6 py-3 border border-white/20 hover:bg-white/10 rounded-xl font-semibold text-white transition-all duration-200">
                        Get In Touch
                    </a>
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

    {{-- Mission & Vision --}}
    <section id="mission" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div>
                    <span class="inline-block bg-indigo-100 text-indigo-700 px-4 py-1 rounded-full text-sm font-semibold tracking-wider">🎯 Our Mission</span>
                    <h2 class="text-3xl md:text-4xl font-bold mt-4 text-slate-800">
                        Revolutionizing <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">School Management</span>
                    </h2>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        Our mission is to provide educational institutions with a comprehensive,
                        cloud-based management system that simplifies administrative tasks,
                        enhances communication, and improves the overall learning experience.
                    </p>
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-gray-700">Streamline administrative processes</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-gray-700">Empower teachers with digital tools</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-gray-700">Enhance parent-teacher communication</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-gray-700">Provide real-time data and analytics</span>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-3xl blur-2xl opacity-20"></div>
                    <img src="{{ asset('images/mission.jpg') }}"
                         class="relative rounded-2xl shadow-2xl w-full h-auto object-cover"
                         alt="Our Mission">
                </div>
            </div>
        </div>
    </section>

    {{-- Core Values --}}
    <section class="py-20 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block bg-indigo-100 text-indigo-700 px-4 py-1 rounded-full text-sm font-semibold tracking-wider">💎 Core Values</span>
                <h2 class="text-3xl md:text-4xl font-bold mt-4 text-slate-800">
                    What Drives <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Us Forward</span>
                </h2>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                    Our core values guide everything we do, from product development to customer support.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 text-center border border-gray-100 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <span class="text-3xl">🎯</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Excellence</h3>
                    <p class="text-gray-600 text-sm mt-2 leading-relaxed">Striving for the highest quality in everything we deliver.</p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 text-center border border-gray-100 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <span class="text-3xl">💡</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Innovation</h3>
                    <p class="text-gray-600 text-sm mt-2 leading-relaxed">Embracing new technologies to solve educational challenges.</p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 text-center border border-gray-100 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <span class="text-3xl">🤝</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Integrity</h3>
                    <p class="text-gray-600 text-sm mt-2 leading-relaxed">Building trust through transparency and honesty.</p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 text-center border border-gray-100 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <span class="text-3xl">🌍</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Accessibility</h3>
                    <p class="text-gray-600 text-sm mt-2 leading-relaxed">Making education accessible to everyone, everywhere.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Team Section --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block bg-indigo-100 text-indigo-700 px-4 py-1 rounded-full text-sm font-semibold tracking-wider">👥 Our Team</span>
                <h2 class="text-3xl md:text-4xl font-bold mt-4 text-slate-800">
                    Meet Our <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Leadership</span>
                </h2>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                    Passionate professionals dedicated to transforming education through technology.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <div class="group bg-gradient-to-br from-gray-50 to-white rounded-2xl p-6 text-center shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-4xl text-white shadow-lg shadow-indigo-200/50">
                        👨‍💼
                    </div>
                    <h4 class="text-lg font-bold text-slate-800 mt-4">Dr. Ram Sharma</h4>
                    <p class="text-indigo-600 text-sm font-medium">CEO & Founder</p>
                    <p class="text-gray-500 text-sm mt-2">20+ years in EdTech</p>
                </div>

                <div class="group bg-gradient-to-br from-gray-50 to-white rounded-2xl p-6 text-center shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-4xl text-white shadow-lg shadow-indigo-200/50">
                        👩‍🏫
                    </div>
                    <h4 class="text-lg font-bold text-slate-800 mt-4">Prof. Sita Adhikari</h4>
                    <p class="text-indigo-600 text-sm font-medium">CTO</p>
                    <p class="text-gray-500 text-sm mt-2">Education Technology Expert</p>
                </div>

                <div class="group bg-gradient-to-br from-gray-50 to-white rounded-2xl p-6 text-center shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-4xl text-white shadow-lg shadow-indigo-200/50">
                        👨‍🎓
                    </div>
                    <h4 class="text-lg font-bold text-slate-800 mt-4">Hari Gurung</h4>
                    <p class="text-indigo-600 text-sm font-medium">Head of Operations</p>
                    <p class="text-gray-500 text-sm mt-2">School Management Specialist</p>
                </div>

                <div class="group bg-gradient-to-br from-gray-50 to-white rounded-2xl p-6 text-center shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-4xl text-white shadow-lg shadow-indigo-200/50">
                        👩‍💻
                    </div>
                    <h4 class="text-lg font-bold text-slate-800 mt-4">Priya Thapa</h4>
                    <p class="text-indigo-600 text-sm font-medium">Lead Developer</p>
                    <p class="text-gray-500 text-sm mt-2">Full Stack Developer</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats / Achievements --}}
    <section class="py-20 bg-gradient-to-br from-slate-900 via-indigo-950 to-purple-950 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">500+</div>
                    <p class="text-gray-300 mt-2">Schools Using Our Platform</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">50K+</div>
                    <p class="text-gray-300 mt-2">Active Students</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">98%</div>
                    <p class="text-gray-300 mt-2">Satisfaction Rate</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">24/7</div>
                    <p class="text-gray-300 mt-2">Support Available</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Timeline / Journey --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block bg-indigo-100 text-indigo-700 px-4 py-1 rounded-full text-sm font-semibold tracking-wider">📜 Our Journey</span>
                <h2 class="text-3xl md:text-4xl font-bold mt-4 text-slate-800">
                    Our <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Milestones</span>
                </h2>
            </div>

            <div class="relative">
                <!-- Vertical Line -->
                <div class="absolute left-1/2 transform -translate-x-1/2 h-full w-0.5 bg-gradient-to-b from-indigo-400 to-purple-400 hidden md:block"></div>

                <div class="space-y-12">
                    <div class="relative flex flex-col md:flex-row items-center">
                        <div class="md:w-1/2 md:pr-12 text-right">
                            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-1 rounded-full text-sm font-semibold inline-block">2024</div>
                            <h3 class="text-xl font-bold text-slate-800 mt-2">Global Expansion</h3>
                            <p class="text-gray-600">Expanded services to 10+ countries worldwide.</p>
                        </div>
                        <div class="hidden md:flex w-8 h-8 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full items-center justify-center text-white text-sm font-bold z-10 shadow-lg shadow-indigo-200/50">4</div>
                        <div class="md:w-1/2 md:pl-12 mt-4 md:mt-0">
                            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                                <p class="text-gray-600 text-sm">Reached 500+ schools and 50,000+ students globally</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative flex flex-col md:flex-row items-center">
                        <div class="md:w-1/2 md:pr-12 text-right order-2 md:order-1 mt-4 md:mt-0">
                            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                                <p class="text-gray-600 text-sm">Launched AI-powered analytics and reporting features</p>
                            </div>
                        </div>
                        <div class="hidden md:flex w-8 h-8 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full items-center justify-center text-white text-sm font-bold z-10 shadow-lg shadow-indigo-200/50 order-1 md:order-2">3</div>
                        <div class="md:w-1/2 md:pl-12 order-1 md:order-3">
                            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-1 rounded-full text-sm font-semibold inline-block">2023</div>
                            <h3 class="text-xl font-bold text-slate-800 mt-2">AI Integration</h3>
                        </div>
                    </div>

                    <div class="relative flex flex-col md:flex-row items-center">
                        <div class="md:w-1/2 md:pr-12 text-right">
                            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-1 rounded-full text-sm font-semibold inline-block">2022</div>
                            <h3 class="text-xl font-bold text-slate-800 mt-2">Mobile App Launch</h3>
                            <p class="text-gray-600">Released iOS and Android mobile applications.</p>
                        </div>
                        <div class="hidden md:flex w-8 h-8 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full items-center justify-center text-white text-sm font-bold z-10 shadow-lg shadow-indigo-200/50">2</div>
                        <div class="md:w-1/2 md:pl-12 mt-4 md:mt-0">
                            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                                <p class="text-gray-600 text-sm">Mobile app downloads exceeded 100,000+</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative flex flex-col md:flex-row items-center">
                        <div class="md:w-1/2 md:pr-12 text-right order-2 md:order-1 mt-4 md:mt-0">
                            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                                <p class="text-gray-600 text-sm">First version launched in Nepal with 10 schools</p>
                            </div>
                        </div>
                        <div class="hidden md:flex w-8 h-8 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full items-center justify-center text-white text-sm font-bold z-10 shadow-lg shadow-indigo-200/50 order-1 md:order-2">1</div>
                        <div class="md:w-1/2 md:pl-12 order-1 md:order-3">
                            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-1 rounded-full text-sm font-semibold inline-block">2021</div>
                            <h3 class="text-xl font-bold text-slate-800 mt-2">Founded</h3>
                            <p class="text-gray-600">Smart School was established in Kathmandu.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-20 bg-gradient-to-br from-slate-900 via-indigo-950 to-purple-950 text-white">
        <div class="max-w-5xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <span class="inline-block bg-white/10 backdrop-blur-sm px-5 py-2 rounded-full text-sm font-semibold text-indigo-300 border border-white/10 mb-6">
                🚀 Join Us
            </span>
            <h2 class="text-3xl md:text-5xl font-bold leading-tight">
                Ready to Transform Your <span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">School?</span>
            </h2>
            <p class="mt-6 text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
                Join hundreds of schools already using Smart School to manage their academic activities efficiently.
            </p>
            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}"
                   class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-2xl font-bold text-white shadow-xl shadow-indigo-500/20 transition-all duration-200 hover:scale-105">
                    Get Started Now
                </a>
                <a href="#contact"
                   class="px-8 py-4 border-2 border-white/30 hover:bg-white/10 rounded-2xl font-semibold text-white transition-all duration-200">
                    Contact Us
                </a>
            </div>
        </div>
    </section>

</x-frontend-layout>
