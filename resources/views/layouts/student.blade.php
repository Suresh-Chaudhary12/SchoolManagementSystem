<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Student Dashbooard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="flex">
        <x-student.sidebar/>
        <div class="flex-1 flex flex-col">
            <x-student.navbar/>
            <main class="p-8">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
