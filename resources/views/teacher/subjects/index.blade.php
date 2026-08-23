<x-layouts.teacher title="Subjects">

    {{-- Header --}}
    <div class="mb-8">
        <div class="flex items-center gap-3">

            <div class="w-12 h-12 rounded-xl bg-green-50
                        flex items-center justify-center text-2xl">
                📚
            </div>

            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                    My Subjects
                </h1>

                <p class="text-gray-500 mt-1">
                    Subjects and classes assigned to you.
                </p>
            </div>

        </div>
    </div>


    @if ($assignments->isEmpty())

        {{-- Empty State --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100
                    p-12 text-center">

            <div class="w-16 h-16 mx-auto rounded-2xl bg-gray-50
                        flex items-center justify-center text-3xl mb-4">
                📭
            </div>

            <h3 class="text-lg font-semibold text-gray-800">
                No Subjects Assigned
            </h3>

            <p class="text-gray-500 text-sm mt-1">
                No subjects have been assigned to you yet.
            </p>

        </div>

    @else

        {{-- Subject Summary --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100
                    px-5 py-4 mb-6">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-gray-500">
                        Total Subjects
                    </p>

                    <p class="text-2xl font-bold text-gray-800">
                        {{ $assignments->count() }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-green-50
                            flex items-center justify-center text-xl">
                    📚
                </div>

            </div>

        </div>


        {{-- Subject Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3
                    gap-5 md:gap-6">

            @foreach ($assignments as $subjectId => $rows)

                @php
                    $subject = $rows->first()->subject;
                @endphp

                <div class="group bg-white rounded-2xl shadow-sm
                            hover:shadow-xl transition-all duration-300
                            border border-gray-100 overflow-hidden">

                    {{-- Card Header --}}
                    <div class="p-6 border-l-4 border-green-500">

                        <div class="flex items-start justify-between gap-3">

                            <div class="flex items-center gap-3">

                                <div class="w-11 h-11 rounded-xl bg-green-50
                                            flex items-center justify-center
                                            text-xl group-hover:scale-105
                                            transition">
                                    📚
                                </div>

                                <div>

                                    <h2 class="text-lg font-bold text-gray-800">
                                        {{ $subject?->subject_name ?? 'N/A' }}
                                    </h2>

                                    @if ($subject?->code)
                                        <p class="text-xs text-gray-400 mt-0.5">
                                            {{ $subject->code }}
                                        </p>
                                    @endif

                                </div>

                            </div>

                        </div>


                        {{-- Assignment Count --}}
                        <div class="mt-5 flex items-center justify-between">

                            <span class="text-xs font-medium text-gray-500">
                                Classes Assigned
                            </span>

                            <span class="px-2.5 py-1 rounded-lg
                                         bg-green-50 text-green-700
                                         text-xs font-bold">
                                {{ $rows->count() }}
                            </span>

                        </div>

                    </div>


                    {{-- Class / Section List --}}
                    <div class="px-6 pb-6 space-y-2">

                        @foreach ($rows as $row)

                            <div class="flex items-center justify-between
                                        gap-3 bg-gray-50
                                        hover:bg-gray-100
                                        rounded-xl px-3 py-2.5
                                        transition">

                                <div class="flex items-center gap-2 min-w-0">

                                    <span class="text-sm">
                                        🏫
                                    </span>

                                    <span class="text-sm font-medium
                                                 text-gray-700 truncate">

                                        {{ $row->section?->schoolClass?->name ?? 'N/A' }}

                                        @if ($row->section?->name)
                                            <span class="text-gray-400">
                                                — {{ $row->section->name }}
                                            </span>
                                        @endif

                                    </span>

                                </div>


                                <span class="shrink-0 text-xs font-medium
                                             text-gray-400">

                                    {{ $row->academicYear?->name ?? '' }}

                                </span>

                            </div>

                        @endforeach

                    </div>

                </div>

            @endforeach

        </div>

    @endif

</x-layouts.teacher>
