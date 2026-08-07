@php
    $school = auth()->user()?->student?->school;
@endphp

<title>{{ $school?->name ?? $title }}</title>

@if ($school?->logo)
    <link rel="icon" type="image/png" href="{{ asset('storage/' . $school->logo) }}">
@else
    <link rel="icon" href="{{ asset('favicon.ico') }}">
@endif
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>{{ $school?->name ?? $title }}</title>

    @if ($school?->logo)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $school->logo) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar Component -->
        <x-student.sidebar />

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-h-screen lg:ml-0">
            <x-student.navbar />
            <main class="p-4 md:p-8 flex-1">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>
