
@extends('admin.layouts.app')

@section('title', 'Edit Attendance')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-stone-800">
            Edit Attendance
        </h2>
        <p class="text-sm text-stone-500 mt-1">
            Correct staff attendance information.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border p-6">

        <div class="mb-6 p-4 bg-stone-50 rounded-lg">
            <p class="text-sm text-stone-500">Staff Member</p>
            <p class="font-bold text-lg">
                {{ $attendance->user->name }}
            </p>

            <p class="text-sm text-stone-500 mt-2">
                Attendance Date
            </p>
            <p class="font-semibold">
                {{ $attendance->attendance_date->format('d M Y') }}
            </p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ route('admin.attendance.update', $attendance->id) }}"
              class="space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Check-in Date & Time
                </label>

                <input
                    type="datetime-local"
                    name="check_in_at"
                    value="{{ old('check_in_at', $attendance->check_in_at?->format('Y-m-d\TH:i')) }}"
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 outline-none">

                @error('check_in_at')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Check-out Date & Time
                </label>

                <input
                    type="datetime-local"
                    name="check_out_at"
                    value="{{ old('check_out_at', $attendance->check_out_at?->format('Y-m-d\TH:i')) }}"
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 outline-none">

                @error('check_out_at')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Attendance Status
                </label>

                <select
                    name="status"
                    required
                    class="w-full border rounded-lg px-4 py-3">

                    <option value="present"
                        @selected(old('status', $attendance->status) == 'present')>
                        Present
                    </option>

                    <option value="absent"
                        @selected(old('status', $attendance->status) == 'absent')>
                        Absent
                    </option>

                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Admin Notes
                </label>

                <textarea
                    name="notes"
                    rows="4"
                    placeholder="Enter correction reason or notes..."
                    class="w-full border rounded-lg px-4 py-3">{{ old('notes', $attendance->notes) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">

                <a href="{{ route('admin.attendance.index') }}"
                   class="px-5 py-3 border rounded-lg hover:bg-stone-100">
                    Cancel
                </a>

                <button type="submit"
                        class="px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white rounded-lg font-semibold">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
