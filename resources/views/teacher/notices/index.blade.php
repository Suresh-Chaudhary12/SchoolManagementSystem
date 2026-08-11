<x-layouts.teacher title="Notices">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">📢 Notices</h1>
        <p class="text-gray-500 mt-1">Latest announcements from your school.</p>
    </div>

    @if ($notices->isEmpty())
        <div class="bg-white rounded-2xl shadow-md p-10 text-center">
            <div class="text-4xl mb-3">📭</div>
            <p class="text-gray-500">No notices posted yet.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($notices as $notice)
                <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-blue-500">
                    <div class="flex flex-wrap justify-between items-start gap-2">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $notice->title }}</h3>
                        <span class="text-xs text-gray-400">
                            {{ optional($notice->posted_date)->format('d M Y') }}
                        </span>
                    </div>
                    <p class="text-gray-600 mt-2 whitespace-pre-line">{{ $notice->description }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $notices->links() }}
        </div>
    @endif

</x-layouts.teacher>
