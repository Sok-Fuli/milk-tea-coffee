
@extends('admin.layouts.app')

@section('title', 'Edit Staff')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <a href="{{ route('admin.staff.index') }}"
           class="text-orange-600 hover:text-orange-700 font-medium text-sm">
            ← Back to Staff
        </a>

        <h2 class="text-2xl font-bold text-stone-800 mt-3">
            Edit Staff Member
        </h2>

        <p class="text-stone-500 text-sm mt-1">
            Update employee information.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-stone-200 p-6 md:p-8">

        <form method="POST"
              action="{{ route('admin.staff.update', $staff->id) }}"
              class="space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">
                    Full Name
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $staff->name) }}"
                       required
                       class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">

                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">
                    Email Address
                </label>

                <input type="email"
                       name="email"
                       value="{{ old('email', $staff->email) }}"
                       required
                       class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">

                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">
                    New Password
                </label>

                <input type="password"
                       name="password"
                       placeholder="Leave blank to keep current password"
                       class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">

                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">
                    Confirm New Password
                </label>

                <input type="password"
                       name="password_confirmation"
                       placeholder="Re-enter new password"
                       class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">
                    Role
                </label>

                <input type="text"
                       value="Staff"
                       disabled
                       class="w-full border border-stone-200 bg-stone-100 text-stone-500 rounded-lg px-4 py-3">
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-4">

                <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-semibold">
                    Save Changes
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
