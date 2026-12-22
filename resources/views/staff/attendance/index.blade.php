
@extends('layouts.app')

@section('title', 'My Attendance')

@section('content')

<div class="max-w-6xl mx-auto px-6 py-10 space-y-8">

    <!-- Page Heading -->
    <div>
        <h1 class="text-3xl font-bold text-stone-900">
            My Attendance
        </h1>
        <p class="text-stone-500 mt-2">
            Track your working hours and attendance records.
        </p>
    </div>

    <!-- Today's Date -->
    <div class="bg-white rounded-2xl border border-orange-100 p-6">
        <p class="text-sm text-stone-500">Today's Date</p>
        <h2 class="text-2xl font-bold mt-2">
            {{ now()->format('d F Y') }}
        </h2>
    </div>

    <!-- Success and Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    <!-- Attendance Status -->
    <div class="bg-white rounded-2xl shadow-sm border border-orange-100 p-6">

        <h2 class="text-xl font-bold mb-6">
            Today's Attendance
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Status -->
            <div class="bg-stone-50 rounded-xl p-5">
                <p class="text-sm text-stone-500">Status</p>

                <p class="text-xl font-bold mt-2
                    {{ $todayAttendance?->status === 'present'
                        ? 'text-green-600'
                        : 'text-orange-500' }}">

                    {{ ucfirst($todayAttendance?->status ?? 'Not Checked In') }}
                </p>
            </div>

            <!-- Check In Time -->
            <div class="bg-stone-50 rounded-xl p-5">
                <p class="text-sm text-stone-500">Check In</p>

                <p class="text-xl font-bold mt-2">
                    {{ $todayAttendance?->check_in_at?->format('h:i A') ?? '--:--' }}
                </p>
            </div>

            <!-- Check Out Time -->
            <div class="bg-stone-50 rounded-xl p-5">
                <p class="text-sm text-stone-500">Check Out</p>

                <p class="text-xl font-bold mt-2">
                    {{ $todayAttendance?->check_out_at?->format('h:i A') ?? '--:--' }}
                </p>
            </div>

        </div>

        <!-- Check In / Check Out Buttons -->
        <div class="flex flex-wrap gap-4 mt-8">

            @if(!$todayAttendance?->check_in_at)

                <form action="{{ route('staff.attendance.checkIn') }}"
                      method="POST">
                    @csrf

                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl font-semibold transition">
                        Check In
                    </button>
                </form>

            @elseif(!$todayAttendance?->check_out_at)

                <form action="{{ route('staff.attendance.checkOut') }}"
                      method="POST">
                    @csrf

                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-xl font-semibold transition">
                        Check Out
                    </button>
                </form>

            @else

                <div class="bg-green-100 text-green-700 px-6 py-3 rounded-xl font-semibold">
                    You have completed today's attendance.
                </div>

            @endif

        </div>

    </div>

    <!-- Attendance History -->
    <div class="bg-white rounded-2xl shadow-sm border border-orange-100 overflow-hidden">

        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">
                Attendance History
            </h2>

            <p class="text-sm text-stone-500 mt-1">
                Your previous attendance records.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-stone-50 text-stone-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Check In</th>
                        <th class="px-6 py-4">Check Out</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($attendanceHistory as $attendance)

                        <tr class="hover:bg-stone-50">

                            <td class="px-6 py-4 font-medium">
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
                                    {{ $attendance->status === 'present'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-700' }}">

                                    {{ ucfirst($attendance->status) }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="text-center py-10 text-stone-500">
                                No attendance records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-5 border-t">
            {{ $attendanceHistory->links() }}
        </div>

    </div>

</div>

@endsection
