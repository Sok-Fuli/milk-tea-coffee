
@extends('admin.layouts.app')

@section('title', 'Attendance Management')

@section('content')

<div class="space-y-6">

    <!-- Page Heading -->
    <div>
        <h2 class="text-2xl font-bold text-stone-800">
            Attendance Management
        </h2>
        <p class="text-stone-500 text-sm mt-1">
            Monitor and manage your staff attendance records.
        </p>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <div class="bg-white p-6 rounded-xl shadow-sm border">
            <p class="text-sm text-stone-500">Total Staff</p>
            <h3 class="text-3xl font-bold mt-2">
                {{ $totalStaff }}
            </h3>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border">
            <p class="text-sm text-stone-500">Present Today</p>
            <h3 class="text-3xl font-bold text-green-600 mt-2">
                {{ $presentToday }}
            </h3>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border">
            <p class="text-sm text-stone-500">Absent Today</p>
            <h3 class="text-3xl font-bold text-red-600 mt-2">
                {{ $absentToday }}
            </h3>
        </div>

    </div>

    <!-- Search and Filters -->
    <div class="bg-white p-5 rounded-xl shadow-sm border">

        <form method="GET"
              action="{{ route('admin.attendance.index') }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-3">

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Search staff name or email..."
                   class="border rounded-lg px-4 py-3">

            <input type="date"
                   name="date"
                   value="{{ $date }}"
                   class="border rounded-lg px-4 py-3">

            <select name="status"
                    class="border rounded-lg px-4 py-3">

                <option value="">All Status</option>
                <option value="present" @selected($status == 'present')>
                    Present
                </option>
                <option value="absent" @selected($status == 'absent')>
                    Absent
                </option>

            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-lg">
                    Search
                </button>

                <a href="{{ route('admin.attendance.index') }}"
                   class="border px-5 py-3 rounded-lg hover:bg-stone-100">
                    Clear
                </a>
            </div>

        </form>

    </div>
    <!-- Mark Staff Absent -->
    <div class="bg-white p-6 rounded-xl shadow-sm border">

        <h3 class="text-lg font-bold text-stone-800 mb-4">
            Mark Staff Absent
        </h3>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST"
            action="{{ route('admin.attendance.markAbsent') }}"
            class="grid grid-cols-1 md:grid-cols-4 gap-3">

            @csrf

            <select name="user_id"
                    required
                    class="border rounded-lg px-4 py-3">

                <option value="">Select Staff</option>

                @foreach($staffMembers as $member)
                    <option value="{{ $member->id }}"
                        @selected(old('user_id') == $member->id)>
                        {{ $member->name }}
                    </option>
                @endforeach

            </select>

            <input type="date"
                name="attendance_date"
                value="{{ old('attendance_date', now()->toDateString()) }}"
                max="{{ now()->toDateString() }}"
                required
                class="border rounded-lg px-4 py-3">

            <input type="text"
                name="notes"
                value="{{ old('notes') }}"
                placeholder="Reason (optional)"
                class="border rounded-lg px-4 py-3">

            <button type="submit"
                    onclick="return confirm('Mark this staff member as absent?')"
                    class="bg-red-500 hover:bg-red-600 text-white rounded-lg px-5 py-3 font-semibold">

                Mark Absent

            </button>

        </form>

    </div>

    <!-- Attendance Table -->
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

        <div class="p-5 border-b">
            <h3 class="font-bold text-lg">
                Staff Attendance Records
            </h3>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-stone-50 text-stone-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Staff Name</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Check In</th>
                        <th class="px-6 py-4">Check Out</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($attendances as $attendance)

                        <tr class="hover:bg-stone-50">

                            <td class="px-6 py-4 font-semibold">
                                {{ $attendance->user->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $attendance->attendance_date->format('d M Y') }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $attendance->check_in_at?->format('h:i A') ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $attendance->check_out_at?->format('h:i A') ?? '-' }}
                            </td>

                            <td class="px-6 py-4">

                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $attendance->status == 'present'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-700' }}">

                                    {{ ucfirst($attendance->status) }}

                                </span>

                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.attendance.edit', $attendance->id) }}"
                                class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">

                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                    Edit

                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="text-center py-12 text-stone-500">
                                No attendance records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-5 border-t">
            {{ $attendances->links() }}
        </div>

    </div>

</div>

@endsection
