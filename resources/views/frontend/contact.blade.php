<x-frontend-layout>

```
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white">
    <div class="container mx-auto px-4 py-16 md:py-20 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold">
            Get In <span class="text-yellow-300">Touch</span>
        </h1>

        <p class="mt-4 max-w-2xl mx-auto text-indigo-100 text-base md:text-lg">
            Have questions or need assistance? We're here to help.
            Contact us through any of the channels below.
        </p>
    </div>
</section>


<!-- Map + Contact Information -->
<section class="py-14 md:py-20 bg-gray-50">
    <div class="container mx-auto px-4">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">

            <!-- LEFT: MAP -->
            <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-gray-100">

                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Find Us
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Visit our office for more information.
                    </p>
                </div>

                <div class="h-[400px] lg:h-[480px]">

                    <!-- Replace this iframe src with your actual Google Maps embed URL -->

                       <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3521.4308600624513!2d82.47062827472884!3d28.041866110659367!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39979479593cd3e7%3A0xc11ea4badfc84a52!2sAmbikeshwari%20College!5e0!3m2!1sen!2snp!4v1787580968295!5m2!1sen!2snp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin">
                    </iframe>


                </div>

            </div>


            <!-- RIGHT: CONTACT INFORMATION -->
            <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6 md:p-8">

                <div class="mb-8">
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                        Contact Information
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Feel free to contact us. Our team will be happy to assist you.
                    </p>
                </div>


                <!-- Phone -->
                <div class="flex items-start gap-4 p-5 rounded-2xl bg-indigo-50 hover:bg-indigo-100 transition duration-300 mb-4">

                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-indigo-600 text-white flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-6 h-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 5a2 2 0 012-2h3.28a1 1 0 011.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Phone
                        </h3>

                        <a href="tel:+15551234567"
                           class="text-gray-600 hover:text-indigo-600">
                            +1 (555) 123-4567
                        </a>

                        <p class="text-gray-500 text-sm">
                            Mon - Fri, 8:00 AM - 6:00 PM
                        </p>
                    </div>

                </div>


                <!-- Email -->
                <div class="flex items-start gap-4 p-5 rounded-2xl bg-pink-50 hover:bg-pink-100 transition duration-300 mb-4">

                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-pink-600 text-white flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-6 h-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Email
                        </h3>

                        <a href="mailto:support@schoolms.com"
                           class="text-gray-600 hover:text-pink-600">
                            support@schoolms.com
                        </a>

                        <p class="text-gray-500 text-sm">
                            We usually respond within 24 hours.
                        </p>
                    </div>

                </div>


                <!-- Location -->
                <div class="flex items-start gap-4 p-5 rounded-2xl bg-green-50 hover:bg-green-100 transition duration-300 mb-4">

                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-green-600 text-white flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-6 h-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Address
                        </h3>

                        <p class="text-gray-600">
                            123 Education Blvd
                        </p>

                        <p class="text-gray-500 text-sm">
                            Learning City, LC 10001
                        </p>
                    </div>

                </div>


                <!-- Website -->
                <div class="flex items-start gap-4 p-5 rounded-2xl bg-yellow-50 hover:bg-yellow-100 transition duration-300">

                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-yellow-500 text-white flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-6 h-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M12 21a9 9 0 100-18 9 9 0 000 18z" />

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3.6 9h16.8M3.6 15h16.8M12 3c2.25 2.48 3.5 5.49 3.5 9s-1.25 6.52-3.5 9c-2.25-2.48-3.5-5.49-3.5-9S9.75 5.48 12 3z" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Website
                        </h3>

                        <p class="text-gray-600">
                            www.schoolms.com
                        </p>

                        <p class="text-gray-500 text-sm">
                            School Management System
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>


<!-- Working Days -->
<section class="py-14 md:py-16 bg-white">

    <div class="container mx-auto px-4 max-w-5xl">

        <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
                Working Days & Hours
            </h2>

            <p class="text-gray-500 mt-2">
                Our support team is available during the following hours.
            </p>
        </div>


        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <!-- Monday-Friday -->
            <div class="group text-center p-6 rounded-2xl border border-gray-200 hover:border-indigo-300 hover:shadow-lg transition duration-300">

                <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-7 h-7"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>

                </div>

                <h3 class="font-bold text-gray-800">
                    Monday - Friday
                </h3>

                <p class="text-gray-500 mt-2">
                    8:00 AM - 6:00 PM
                </p>

            </div>




            <!-- Sunday -->
            <div class="group text-center p-6 rounded-2xl border border-gray-200 hover:border-red-300 hover:shadow-lg transition duration-300">

                <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-red-100 text-red-600 flex items-center justify-center group-hover:bg-red-600 group-hover:text-white transition duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-7 h-7"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>

                </div>

                <h3 class="font-bold text-gray-800">
                   Saturday - Sunday
                </h3>

                <p class="text-red-500 font-semibold mt-2">
                    Closed
                </p>

            </div>


            <!-- Holidays -->
            <div class="group text-center p-6 rounded-2xl border border-gray-200 hover:border-yellow-300 hover:shadow-lg transition duration-300">

                <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center group-hover:bg-yellow-500 group-hover:text-white transition duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-7 h-7"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>

                </div>

                <h3 class="font-bold text-gray-800">
                    Public Holidays
                </h3>

                <p class="text-red-500 font-semibold mt-2">
                    Closed
                </p>

            </div>

        </div>

    </div>

</section>


<!-- Social Media -->
<section class="py-14 bg-gray-50">

    <div class="container mx-auto px-4 text-center">

        <h2 class="text-3xl font-bold text-gray-800">
            Connect With Us
        </h2>

        <p class="text-gray-500 mt-2 mb-8">
            Follow us on social media for latest updates and announcements.
        </p>


       <div class="flex flex-wrap justify-center gap-5">

    <!-- Facebook -->
    <a href="#"
       class="group w-16 h-16 rounded-2xl bg-white shadow-md border border-gray-100
              flex items-center justify-center text-blue-600
              hover:bg-blue-600 hover:text-white hover:-translate-y-1
              hover:shadow-xl transition duration-300">

        <i class="fa-brands fa-facebook-f text-2xl"></i>

    </a>


    <!-- Instagram -->
    <a href="#"
       class="group w-16 h-16 rounded-2xl bg-white shadow-md border border-gray-100
              flex items-center justify-center text-pink-600
              hover:bg-pink-600 hover:text-white hover:-translate-y-1
              hover:shadow-xl transition duration-300">

        <i class="fa-brands fa-instagram text-2xl"></i>

    </a>


    <!-- TikTok -->
    <a href="#"
       class="group w-16 h-16 rounded-2xl bg-white shadow-md border border-gray-100
              flex items-center justify-center text-gray-800
              hover:bg-gray-900 hover:text-white hover:-translate-y-1
              hover:shadow-xl transition duration-300">

        <i class="fa-brands fa-tiktok text-2xl"></i>

    </a>


    <!-- YouTube -->
    <a href="#"
       class="group w-16 h-16 rounded-2xl bg-white shadow-md border border-gray-100
              flex items-center justify-center text-red-600
              hover:bg-red-600 hover:text-white hover:-translate-y-1
              hover:shadow-xl transition duration-300">

        <i class="fa-brands fa-youtube text-2xl"></i>

    </a>

</div>

    </div>

</section>


<!-- Bottom CTA -->
<section class="py-12 bg-indigo-700 text-white">

    <div class="container mx-auto px-4 text-center">

        <h2 class="text-2xl md:text-3xl font-bold">
            We're Here to Help
        </h2>

        <p class="mt-2 text-indigo-200">
            Have questions about our School Management System?
            Get in touch with us today.
        </p>

        <div class="mt-6 flex flex-wrap justify-center gap-4">

            <a href="tel:+15551234567"
               class="px-6 py-3 rounded-xl bg-white text-indigo-700 font-semibold hover:bg-indigo-50 transition">
                Call Us
            </a>

            <a href="mailto:support@schoolms.com"
               class="px-6 py-3 rounded-xl border border-white font-semibold hover:bg-white hover:text-indigo-700 transition">
                Send Email
            </a>

        </div>

    </div>

</section>
```

</x-frontend-layout>
