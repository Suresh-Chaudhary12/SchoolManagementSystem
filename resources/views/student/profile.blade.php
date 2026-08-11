<x-layouts.student title="Profile">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">👤 My Profile</h1>
        <p class="text-gray-500 mt-1">Your personal and academic information.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Personal Information</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Full Name</p>
                    <p class="font-medium text-gray-800">{{ $student->user?->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="font-medium text-gray-800">{{ $student->user?->email ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Admission No.</p>
                    <p class="font-medium text-gray-800">{{ $student->admission_no ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Gender</p>
                    <p class="font-medium text-gray-800">{{ ucfirst($student->gender ?? 'N/A') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Date of Birth</p>
                    <p class="font-medium text-gray-800">{{ optional($student->dob)->format('d M Y') ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Phone</p>
                    <p class="font-medium text-gray-800">{{ $student->phone ?? 'N/A' }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-sm text-gray-500">Address</p>
                    <p class="font-medium text-gray-800">{{ $student->address ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Guardian Name</p>
                    <p class="font-medium text-gray-800">{{ $student->guardian_name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Guardian Contact</p>
                    <p class="font-medium text-gray-800">{{ $student->guardian_contact ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Academic</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-500">School</p>
                    <p class="font-medium text-gray-800">{{ $student->school?->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Class / Section</p>
                    <p class="font-medium text-gray-800">
                        {{ $enrollment?->section?->schoolClass?->name ?? 'N/A' }}
                        {{ $enrollment?->section?->name ?? '' }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Roll No.</p>
                    <p class="font-medium text-gray-800">{{ $enrollment?->roll_no ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Academic Year</p>
                    <p class="font-medium text-gray-800">{{ $enrollment?->academicYear?->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <p class="font-medium text-gray-800">{{ ucfirst($student->status ?? 'N/A') }}</p>
                </div>
            </div>
        </div>
    </div>

</x-layouts.student>
