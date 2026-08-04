{{-- resources/views/frontend/admission.blade.php --}}
<x-frontend-layout>
    <div class="min-h-screen bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-8">
                <h2 class="text-3xl font-bold text-white text-center">
                    Student Admission Request
                </h2>

                <p class="text-blue-100 text-center mt-2">
                    Complete the form below to apply for admission.
                </p>
            </div>

            <!-- Form -->
            <div class="p-6 md:p-8">
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Please fix the following errors:</h3>
                                <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-green-700">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Show waiting message when success -->
                    <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-500 animate-pulse" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700 font-medium">
                                    Your admission request has been submitted successfully!
                                </p>
                                <p class="text-sm text-blue-600 mt-1">
                                    Please wait for the admin to review and approve your application. You will receive a notification once your request is processed.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-red-700">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Show form only if no success message -->
                @if (!session('success'))
                    <form id="admissionForm" method="POST" action="{{ route('admission.request.submit') }}" class="space-y-6">
                        @csrf

                        <!-- School Selection Section -->
                        <div class="border-b border-gray-200 pb-6">
                            <div class="flex items-center mb-4">
                                <div class="flex-shrink-0 bg-purple-100 rounded-full p-2">
                                    <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <h3 class="ml-2 text-lg font-semibold text-gray-800">School Selection</h3>
                                <span class="ml-2 text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded-full">Required</span>
                            </div>

                            <div class="grid grid-cols-1 gap-6">
                                @if(isset($school) && $school)
                                    <!-- Show selected school -->
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                        <div class="flex items-center">
                                            @if($school->logo)
                                                <img src="{{ asset('storage/' . $school->logo) }}"
                                                     alt="{{ $school->name }}"
                                                     class="h-12 w-12 rounded-full object-cover mr-4 border-2 border-blue-300">
                                            @else
                                                <div class="h-12 w-12 rounded-full bg-blue-200 flex items-center justify-center mr-4">
                                                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                    </svg>
                                                </div>
                                            @endif
                                            <div>
                                                <p class="text-sm text-gray-600">Applying for:</p>
                                                <p class="font-semibold text-blue-700">{{ $school->name }}</p>
                                                @if($school->address)
                                                    <p class="text-xs text-gray-500">{{ $school->address }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="school_id" value="{{ $school->id }}">
                                @else
                                    <!-- School dropdown -->
                                    <div>
                                        <label for="school_id" class="block text-sm font-medium text-gray-700 mb-1">
                                            Select School <span class="text-red-500">*</span>
                                        </label>
                                        <select id="school_id" name="school_id" required
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('school_id') border-red-500 @enderror">
                                            <option value="">-- Select a School --</option>
                                            @php
                                                $schools = \App\Models\School::where('status', true)->get();
                                            @endphp
                                            @foreach($schools as $schoolOption)
                                                <option value="{{ $schoolOption->id }}" {{ old('school_id') == $schoolOption->id ? 'selected' : '' }}>
                                                    {{ $schoolOption->name }}
                                                    @if($schoolOption->address)
                                                        - {{ $schoolOption->address }}
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('school_id')
                                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Personal Information Section -->
                        <div class="border-b border-gray-200 pb-6">
                            <div class="flex items-center mb-4">
                                <div class="flex-shrink-0 bg-blue-100 rounded-full p-2">
                                    <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <h3 class="ml-2 text-lg font-semibold text-gray-800">Personal Information</h3>
                                <span class="ml-2 text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">Student Details</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Name -->
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Full Name <span class="text-red-500">*</span>
                                    </label>
                                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('name') border-red-500 @enderror"
                                        placeholder="Enter your full name">
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                        Email Address <span class="text-red-500">*</span>
                                    </label>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('email') border-red-500 @enderror"
                                        placeholder="you@example.com">
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">This email must be unique for this school</p>
                                </div>

                                <!-- Gender -->
                                <div>
                                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">
                                        Gender <span class="text-red-500">*</span>
                                    </label>
                                    <select id="gender" name="gender" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('gender') border-red-500 @enderror">
                                        <option value="">Select Gender</option>
                                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('gender')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Date of Birth -->
                                <div>
                                    <label for="dob" class="block text-sm font-medium text-gray-700 mb-1">
                                        Date of Birth <span class="text-red-500">*</span>
                                    </label>
                                    <input id="dob" type="date" name="dob" value="{{ old('dob') }}"
                                        required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('dob') border-red-500 @enderror">
                                    @error('dob')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Address -->
                                <div class="md:col-span-2">
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                                        Residential Address <span class="text-red-500">*</span>
                                    </label>
                                    <input id="address" type="text" name="address" value="{{ old('address') }}"
                                        required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('address') border-red-500 @enderror"
                                        placeholder="Enter your complete residential address">
                                    @error('address')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Guardian Information Section -->
                        <div class="border-b border-gray-200 pb-6">
                            <div class="flex items-center mb-4">
                                <div class="flex-shrink-0 bg-green-100 rounded-full p-2">
                                    <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <h3 class="ml-2 text-lg font-semibold text-gray-800">Guardian Information</h3>
                                <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Parent/Guardian</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Guardian Name -->
                                <div>
                                    <label for="guardian_name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Guardian Full Name <span class="text-red-500">*</span>
                                    </label>
                                    <input id="guardian_name" type="text" name="guardian_name"
                                        value="{{ old('guardian_name') }}" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('guardian_name') border-red-500 @enderror"
                                        placeholder="Enter guardian's full name">
                                    @error('guardian_name')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Guardian Contact -->
                                <div>
                                    <label for="guardian_contact" class="block text-sm font-medium text-gray-700 mb-1">
                                        Contact Number <span class="text-red-500">*</span>
                                    </label>
                                    <input id="guardian_contact" type="text" name="guardian_contact"
                                        value="{{ old('guardian_contact') }}" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('guardian_contact') border-red-500 @enderror"
                                        placeholder="Enter guardian's phone number">
                                    @error('guardian_contact')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Remarks Section -->
                        <div class="border-b border-gray-200 pb-6">
                            <div class="flex items-center mb-4">
                                <div class="flex-shrink-0 bg-yellow-100 rounded-full p-2">
                                    <svg class="h-5 w-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </div>
                                <h3 class="ml-2 text-lg font-semibold text-gray-800">Additional Information</h3>
                                <span class="ml-2 text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full">Optional</span>
                            </div>

                            <div>
                                <label for="remarks" class="block text-sm font-medium text-gray-700 mb-1">
                                    Remarks / Additional Notes
                                </label>
                                <textarea id="remarks" name="remarks" rows="4"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('remarks') border-red-500 @enderror"
                                    placeholder="Any additional information you'd like to share...">{{ old('remarks') }}</textarea>
                                @error('remarks')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Section -->
                        <div>
                            <div class="flex items-center mb-4">
                                <input id="terms" type="checkbox" name="terms" required
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="terms" class="ml-2 block text-sm text-gray-700">
                                    I agree to the <a href="#" class="text-blue-600 hover:underline">Terms of Service</a> and <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a> <span class="text-red-500">*</span>
                                </label>
                            </div>

                            <div class="flex flex-col space-y-4">
                                <button type="submit" id="submitBtn"
                                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                    </svg>
                                    Submit Admission Request
                                </button>

                                <p class="text-center text-sm text-gray-600">
                                    Already have an account?
                                    <a href="{{ route('login') }}"
                                        class="font-medium text-blue-600 hover:text-blue-500 hover:underline">
                                        Sign in here
                                    </a>
                                </p>
                            </div>
                        </div>
                    </form>
                @else
                    <!-- Show a button to go back or submit another request -->
                    <div class="mt-6 text-center">
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Submit Another Request
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.getElementById('admissionForm');
                const submitBtn = document.getElementById('submitBtn');

                if (form && submitBtn) {
                    form.addEventListener('submit', function(e) {
                        // Validate terms checkbox
                        const termsCheckbox = document.getElementById('terms');
                        if (!termsCheckbox.checked) {
                            e.preventDefault();
                            alert('Please agree to the Terms of Service and Privacy Policy before submitting.');
                            return;
                        }

                        // Show loading state
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = `
                            <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Submitting...
                        `;
                        submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
                    });
                }

                // School selection change
                const schoolSelect = document.getElementById('school_id');
                if (schoolSelect) {
                    schoolSelect.addEventListener('change', function() {
                        // You can add AJAX here to load classes/sections for selected school
                        console.log('School selected:', this.value);
                    });
                }
            });
        </script>
    @endpush

    @push('styles')
        <style>
            /* Loading button animation */
            @keyframes spin {
                to { transform: rotate(360deg); }
            }
            .animate-spin {
                animation: spin 1s linear infinite;
            }

            /* Pulse animation for waiting message */
            @keyframes pulse {
                0%, 100% {
                    opacity: 1;
                }
                50% {
                    opacity: 0.5;
                }
            }
            .animate-pulse {
                animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            }

            /* Smooth transitions */
            .transition {
                transition: all 0.2s ease-in-out;
            }
        </style>
    @endpush
</x-frontend-layout>
