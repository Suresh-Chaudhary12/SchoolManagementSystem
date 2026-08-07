@props([
    'title' => 'Teacher Portal',
    'pageTitle' => null,
    'pageId' => null,
    'hideSidebar' => false,
])

@php
    $user = auth()->user();
    $school = $user?->teacher?->school;
    $fullTitle = $pageTitle ? $pageTitle . ' - ' . ($school?->name ?? $title) : ($school?->name ?? $title);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $school?->description ?? 'Teacher Portal' }}">

    <title>{{ $fullTitle }}</title>

    @if($school?->logo)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $school->logo) }}">
        <meta property="og:image" content="{{ asset('storage/' . $school->logo) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif

    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $school?->description ?? 'Teacher Portal' }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        <x-teacher.sidebar :school="$school" :user="$user" />

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-h-screen">
            {{-- Changed from lg:ml-72 to flex-1 --}}

            {{-- Navbar --}}
            <x-teacher.navbar :school="$school" :user="$user" />

            {{-- Page Content --}}
            <main class="flex-1 p-6">
                {{ $slot }}
            </main>

        </div>

    </div>

    @stack('scripts')

</body>
</html>
