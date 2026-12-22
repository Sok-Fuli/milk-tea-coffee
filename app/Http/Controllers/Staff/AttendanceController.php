<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AttendanceController extends Controller
{
    // Display today's attendance and history
    public function index()
    {
        $user = auth()->user();

        $today = now()->toDateString();

        $todayAttendance = $user->attendances()
            ->whereDate('attendance_date', $today)
            ->first();

        $attendanceHistory = $user->attendances()
            ->latest('attendance_date')
            ->paginate(10);

        return view('staff.attendance.index', compact(
            'todayAttendance',
            'attendanceHistory'
        ));
    }

    // Staff check in
    public function checkIn()
    {
        $user = auth()->user();

        if ($user->role !== 'staff' || !$user->is_active) {
            abort(403);
        }

        $today = now()->toDateString();

        $attendance = DB::transaction(function () use ($user, $today) {

            $attendance = Attendance::where('user_id', $user->id)
                ->whereDate('attendance_date', $today)
                ->lockForUpdate()
                ->first();

            if ($attendance && $attendance->check_in_at) {
                return null;
            }

            if (!$attendance) {
                $attendance = new Attendance();

                $attendance->user_id = $user->id;
                $attendance->attendance_date = $today;
            }

            $attendance->check_in_at = now();

            $attendance->status = 'present';

            $attendance->save();

            return $attendance;
        });

        if (!$attendance) {
            return back()->with(
                'error',
                'You have already checked in today.'
            );
        }

        return back()->with(
            'success',
            'Check-in successful!'
        );
    }

    // Staff check out
    public function checkOut()
    {
        $user = auth()->user();

        if ($user->role !== 'staff' || !$user->is_active) {
            abort(403);
        }

        $today = now()->toDateString();

        $attendance = DB::transaction(function () use ($user, $today) {

            $attendance = Attendance::where('user_id', $user->id)
                ->whereDate('attendance_date', $today)
                ->lockForUpdate()
                ->first();

            if (!$attendance || !$attendance->check_in_at) {
                return null;
            }

            if ($attendance->check_out_at) {
                return null;
            }

            $attendance->check_out_at = now();

            $attendance->save();

            return $attendance;
        });

        if (!$attendance) {
            return back()->with(
                'error',
                'You must check in first, or you have already checked out.'
            );
        }

        return back()->with(
            'success',
            'Check-out successful!'
        );
    }
}
