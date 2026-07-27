@extends('layouts.student')

@section('title','Dashboard')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

    <div class="bg-white rounded-xl shadow p-6">

        <p class="text-gray-500">
            Attendance
        </p>

        <h2 class="text-4xl font-bold mt-2 text-blue-600">

            95%

        </h2>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <p class="text-gray-500">
            Notices
        </p>

        <h2 class="text-4xl font-bold mt-2 text-green-600">

            6

        </h2>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <p class="text-gray-500">
            Results
        </p>

        <h2 class="text-4xl font-bold mt-2 text-orange-500">

            0

        </h2>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <p class="text-gray-500">
            Total Fees Due
        </p>

        <h2 class="text-4xl font-bold mt-2 text-purple-600">

            3300

        </h2>

    </div>

</div>

@endsection
