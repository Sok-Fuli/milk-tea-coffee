
@extends('admin.layouts.app')

@section('title', 'Add Staff')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <a href="{{ route('admin.staff.index') }}"
           class="text-orange-600 hover:text-orange-700 font-medium text-sm">
            ← Back to Staff
        </a>

        <h2 class="text-2xl font-bold text-stone-800 mt-3">
            Add New Staff
        </h2>

        <p class="text-stone-500 text-sm mt-1">
            Create a new employee account.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-stone-200 p-6 md:p-8">

        <form method="POST" action="{{ route('admin.staff.store') }}"
              class="space-y-5">

            @csrf

            <!-- Name -->
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">
                    Full Name
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter staff full name"
                       required
                       class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">

                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">
                    Email Address
                </label>

                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="example@email.com"
                       required
                       class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">

                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">
                    Password
                </label>

                <input type="password"
                       name="password"
                       placeholder="Minimum 8 characters"
                       required
                       class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">

                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">
                    Confirm Password
                </label>

                <input type="password"
                       name="password_confirmation"
                       placeholder="Re-enter password"
                       required
                       class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">
            </div>

            <!-- Role -->
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">
                    Staff Role
                </label>

                <input type="text"
                       value="Staff"
                       disabled
                       class="w-full border border-stone-200 bg-stone-100 text-stone-500 rounded-lg px-4 py-3">

                <p class="text-xs text-stone-500 mt-1">
                    New accounts created here automatically receive the staff role.
                </p>
            </div>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 pt-4">

                <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-semibold">
                    Create Staff Account
                </button>

                <a href="{{ route('admin.staff.index') }}"
                   class="text-center border border-stone-300 hover:bg-stone-100 px-6 py-3 rounded-lg font-medium">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
