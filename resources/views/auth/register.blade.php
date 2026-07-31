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

                <form id="admissionForm" method="POST" action="{{ route('admission.request.submit') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Personal Information Section -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Personal Information</h3>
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
                            </div>
                        </div>
                    </div>

                    <!-- Student Information Section -->
                    <div class="border-b border-gray-200 pb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                                    Address <span class="text-red-500">*</span>
                                </label>
                                <input id="address" type="text" name="address" value="{{ old('address') }}"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('address') border-red-500 @enderror"
                                    placeholder="Enter your address">
                                @error('address')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Guardian Name -->
                            <div>
                                <label for="guardian_name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Guardian Name <span class="text-red-500">*</span>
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
                                    Guardian Contact <span class="text-red-500">*</span>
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
            </div>
        </div>
    </div>

    @push('scripts')
        <!-- Include SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Show success message if exists
                @if(session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: '🎉 Success!',
                        text: '{{ session('success') }}',
                        timer: 5000,
                        timerProgressBar: true,
                        showConfirmButton: true,
                        confirmButtonColor: '#2563eb',
                        confirmButtonText: 'OK',
                        backdrop: 'rgba(0,0,0,0.4)',
                        customClass: {
                            popup: 'rounded-lg shadow-2xl',
                            title: 'text-2xl font-bold text-gray-800',
                            confirmButton: 'px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-150'
                        }
                    });
                @endif

                // Show error message if exists
                @if(session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: '❌ Error!',
                        text: '{{ session('error') }}',
                        timer: 5000,
                        timerProgressBar: true,
                        showConfirmButton: true,
                        confirmButtonColor: '#dc2626',
                        confirmButtonText: 'Try Again',
                        backdrop: 'rgba(0,0,0,0.4)',
                        customClass: {
                            popup: 'rounded-lg shadow-2xl',
                            title: 'text-2xl font-bold text-gray-800',
                            confirmButton: 'px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg transition duration-150'
                        }
                    });
                @endif

                // Show validation errors if any
                @if($errors->any())
                    Swal.fire({
                        icon: 'warning',
                        title: '⚠️ Validation Error!',
                        html: `
                            <div style="text-align: left;">
                                <p class="font-medium text-gray-700 mb-2">Please fix the following errors:</p>
                                <ul style="list-style: disc; padding-left: 20px; color: #dc2626;">
                                    @foreach($errors->all() as $error)
                                        <li style="margin: 5px 0;">{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        `,
                        showConfirmButton: true,
                        confirmButtonColor: '#2563eb',
                        confirmButtonText: 'OK, I understand',
                        backdrop: 'rgba(0,0,0,0.4)',
                        customClass: {
                            popup: 'rounded-lg shadow-2xl max-w-md',
                            confirmButton: 'px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-150'
                        }
                    });
                @endif

                // Form submission with loading state
                const form = document.getElementById('admissionForm');
                const submitBtn = document.getElementById('submitBtn');

                if (form) {
                    form.addEventListener('submit', function(e) {
                        // Validate terms checkbox
                        const termsCheckbox = document.getElementById('terms');
                        if (!termsCheckbox.checked) {
                            e.preventDefault();
                            Swal.fire({
                                icon: 'warning',
                                title: '⚠️ Terms Required',
                                text: 'Please agree to the Terms of Service and Privacy Policy before submitting.',
                                confirmButtonColor: '#2563eb',
                                confirmButtonText: 'OK',
                            });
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

                        // Show confirmation dialog before submit
                        e.preventDefault();
                        Swal.fire({
                            icon: 'question',
                            title: '📝 Confirm Submission',
                            text: 'Are you sure you want to submit this admission request?',
                            showCancelButton: true,
                            confirmButtonColor: '#2563eb',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Yes, Submit',
                            cancelButtonText: 'Cancel',
                            backdrop: 'rgba(0,0,0,0.4)',
                            customClass: {
                                popup: 'rounded-lg shadow-2xl',
                                confirmButton: 'px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-150',
                                cancelButton: 'px-6 py-2.5 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition duration-150'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Submit the form
                                form.submit();
                            } else {
                                // Reset button state
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = `
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                    </svg>
                                    Submit Admission Request
                                `;
                                submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
                            }
                        });
                    });
                }

                // Profile photo preview
                const photoInput = document.getElementById('profile_photo');
                const previewContainer = document.getElementById('photo-preview');
                const previewImage = document.getElementById('preview-image');

                if (photoInput) {
                    photoInput.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(event) {
                                previewImage.src = event.target.result;
                                previewContainer.classList.remove('hidden');
                            };
                            reader.readAsDataURL(file);
                        } else {
                            previewContainer.classList.add('hidden');
                        }
                    });
                }
            });
        </script>
    @endpush

    @push('styles')
        <style>
            /* SweetAlert2 custom styles */
            .swal2-popup {
                font-family: inherit !important;
            }
            .swal2-title {
                font-weight: 600 !important;
            }
            .swal2-html-container {
                font-size: 16px !important;
            }
            .swal2-actions {
                gap: 8px !important;
            }
            /* Loading button animation */
            @keyframes spin {
                to { transform: rotate(360deg); }
            }
            .animate-spin {
                animation: spin 1s linear infinite;
            }
        </style>
    @endpush
</x-frontend-layout>
