<x-layouts.student title="subjects">
    <div class="max-w-6xl mx-auto px-4 py-8">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">📚 My Subjects</h1>
            <p class="text-gray-500">Subjects for your current class</p>
        </div>

        @if($enrollment && $enrollment->section && $enrollment->section->schoolClass)
            <div class="bg-white rounded-lg shadow p-5 mb-6">
                <p class="text-sm text-gray-500">Class</p>
                <p class="text-lg font-semibold">
                    {{ $enrollment->section->schoolClass->name }} - {{ $enrollment->section->name }}
                </p>
            </div>
        @endif

        @if($subjects->isEmpty())
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <div class="text-4xl mb-2">📭</div>
                <p class="text-gray-500">No subjects assigned to your class yet.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($subjects as $subject)
                    <div class="bg-white rounded-lg shadow p-5 hover:shadow-md transition">
                        <div class="flex items-center gap-3">
                            <div class="text-2xl">📖</div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $subject->subject_name }}</p>
                                <p class="text-sm text-gray-500">Code: {{ $subject->code ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div> 
        @endif

    </div>
</x-layouts.student>
