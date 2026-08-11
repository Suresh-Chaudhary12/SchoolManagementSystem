<x-layouts.student title="Timetable">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">🗓️ Timetable</h1>
        <p class="text-gray-500 mt-1">
            {{ $enrollment?->section?->schoolClass?->name ?? 'N/A' }}
            {{ $enrollment?->section?->name ?? '' }}
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-md p-10 text-center">
        <div class="text-4xl mb-3">🚧</div>
        <p class="text-gray-500">The timetable feature is coming soon.</p>
    </div>

</x-layouts.student>
