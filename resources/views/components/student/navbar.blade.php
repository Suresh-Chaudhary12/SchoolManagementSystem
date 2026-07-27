<header class="bg-white shadow-sm">
    <div class="flex justify-between items-center px-8 py-6">
        <div>
            <h2 class="text-2xl font-bold">
                Student Dashboard
            </h2>
            <p class="text-gray-500">
                Welcome back,
                {{Auth::user()?->name}}
            </p>
        </div>
        <div class="flex items-center gap-5">
            <span class="font-semibold">
                {{Auth::user()?->email}}
            </span>
            <form action="{{route('logout')}}" method="POST">
                @csrf
                <button class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg">
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>
