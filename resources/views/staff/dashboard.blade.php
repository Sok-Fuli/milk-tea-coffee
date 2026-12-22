
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-100 min-h-screen">

    <header class="bg-white shadow-sm px-6 py-5 flex justify-between items-center">
        <h1 class="text-xl font-bold text-orange-600">
            Milk Tea & Coffee
        </h1>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="text-red-600 font-semibold">
                Logout
            </button>
        </form>
    </header>

    <main class="max-w-6xl mx-auto p-6 md:p-10">

        <div class="mb-8">
            <h2 class="text-3xl font-bold text-stone-800">
                Welcome, {{ auth()->user()->name }}!
            </h2>

            <p class="text-stone-500 mt-2">
                Welcome to your staff dashboard.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <div class="text-3xl mb-4">🕒</div>

                <h3 class="text-xl font-bold text-stone-800">
                    Attendance
                </h3>

                <p class="text-stone-500 text-sm mt-2 mb-5">
                    Record your daily working hours.
                </p>

                <a href="{{ route('staff.attendance.index') }}"
                   class="inline-block bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-lg font-semibold">
                    Manage Attendance
                </a>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <div class="text-3xl mb-4">👤</div>

                <h3 class="text-xl font-bold text-stone-800">
                    My Account
                </h3>

                <p class="text-stone-500 mt-2">
                    {{ auth()->user()->email }}
                </p>

                <p class="text-sm text-green-600 font-semibold mt-3">
                    Staff Account
                </p>
            </div>

        </div>

    </main>

</body>
</html>
