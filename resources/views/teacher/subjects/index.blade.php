<x-layouts.teacher title="Subjects">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">📚 My Subjects</h1>
        <p class="text-gray-500 mt-1">Subjects and classes assigned to you.</p>
    </div>

    @if ($assignments->isEmpty())
        <div class="bg-white rounded-2xl shadow-md p-10 text-center">
            <div class="text-4xl mb-3">📭</div>
            <p class="text-gray-500">No subjects assigned to you yet.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            @foreach ($assignments as $subjectId => $rows)
                @php $subject = $rows->first()->subject; @endphp
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-green-500">
                    <p class="text-lg font-semibold text-gray-800">{{ $subject?->subject_name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-400 mb-3">{{ $subject?->code ?? '' }}</p>

                    <div class="space-y-1.5">
                        @foreach ($rows as $row)
                            <div class="flex items-center justify-between text-sm bg-gray-50 rounded-lg px-3 py-2">
                                <span class="text-gray-600">
                                    {{ $row->section?->schoolClass?->name ?? 'N/A' }} {{ $row->section?->name ?? '' }}
                                </span>
                                <span class="text-xs text-gray-400">{{ $row->academicYear?->name ?? '' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</x-layouts.teacher>
