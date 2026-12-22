<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AttendanceController extends Controller
{
    // Display all staff attendance
    public function index(Request $request): View
    {
        // Get search and filter values
        $search = $request->search;
        $date = $request->date;
        $status = $request->status;

        // Get all attendance records
        $query = Attendance::with('user')
            ->whereHas('user', function ($q) {
                $q->where('role', 'staff');
            });

        // Search by staff name or email
        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by attendance date
        if ($date) {
            $query->whereDate('attendance_date', $date);
        }

        // Filter by attendance status
        if ($status) {
            $query->where('status', $status);
        }

        // Paginate attendance records
        $attendances = $query
            ->latest('attendance_date')
            ->latest('check_in_at')
            ->paginate(10)
            ->withQueryString();

        // Attendance statistics
        $totalStaff = User::where('role', 'staff')->count();

        $today = now()->toDateString();

        $presentToday = Attendance::whereDate(
            'attendance_date', $today
        )->where('status', 'present')
         ->whereHas('user', function ($q) {
             $q->where('role', 'staff');
         })->count();

        $absentToday = Attendance::whereDate(
            'attendance_date', $today
        )->where('status', 'absent')
         ->whereHas('user', function ($q) {
             $q->where('role', 'staff');
         })->count();

        $staffMembers = User::where('role', 'staff')
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

        return view('admin.attendance.index', compact(
            'attendances',
            'totalStaff',
            'presentToday',
            'absentToday',
            'search',
            'date',
            'status',
            'staffMembers'
        ));
    }
    // Admin manually marks staff absent
    public function markAbsent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'attendance_date' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $staff = User::where('role', 'staff')
            ->where('is_active', true)
            ->findOrFail($validated['user_id']);

        $existing = Attendance::where('user_id', $staff->id)
            ->whereDate('attendance_date', $validated['attendance_date'])
            ->exists();

        if ($existing) {
            return back()->with(
                'error',
                'Attendance has already been recorded for this staff member on this date.'
            );
        }

        Attendance::create([
            'user_id' => $staff->id,
            'attendance_date' => $validated['attendance_date'],
            'status' => 'absent',
            'notes' => $validated['notes'] ?? null,
            'marked_by' => auth()->id(),
        ]);

        return back()->with(
            'success',
            'Staff absence recorded successfully!'
        );
    }
        // Display attendance edit form
    public function edit(Attendance $attendance): View
    {
        $attendance = Attendance::with('user')
            ->whereHas('user', function ($query) {
                $query->where('role', 'staff');
            })
            ->findOrFail($attendance->id);

        return view('admin.attendance.edit', compact('attendance'));
    }

    // Update attendance record
    public function update(
        Request $request,
        Attendance $attendance
    ): RedirectResponse {

        $attendance = Attendance::whereHas('user', function ($query) {
            $query->where('role', 'staff');
        })->findOrFail($attendance->id);

        $validated = $request->validate([
            'check_in_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'check_out_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'status' => ['required', 'in:present,absent'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $timezone = config('app.timezone');

        $checkIn = !empty($validated['check_in_at'])
            ? \Illuminate\Support\Carbon::createFromFormat(
                'Y-m-d\TH:i',
                $validated['check_in_at'],
                $timezone
            )
            : null;

        $checkOut = !empty($validated['check_out_at'])
            ? \Illuminate\Support\Carbon::createFromFormat(
                'Y-m-d\TH:i',
                $validated['check_out_at'],
                $timezone
            )
            : null;

        // Check-out cannot exist without check-in
        if ($checkOut && !$checkIn) {
            return back()
                ->withInput()
                ->withErrors([
                    'check_out_at' => 'Please enter check-in time first.',
                ]);
        }

        // Check-out must be later than check-in
        if ($checkIn && $checkOut && $checkOut->lessThanOrEqualTo($checkIn)) {
            return back()
                ->withInput()
                ->withErrors([
                    'check_out_at' => 'Check-out must be later than check-in.',
                ]);
        }

        // Absent staff should not have check-in/out times
        if ($validated['status'] === 'absent') {
            $checkIn = null;
            $checkOut = null;
        }

        // Present staff must have checked in
        if ($validated['status'] === 'present' && !$checkIn) {
            return back()
                ->withInput()
                ->withErrors([
                    'check_in_at' => 'Present staff must have a check-in time.',
                ]);
        }

        $attendance->check_in_at = $checkIn;
        $attendance->check_out_at = $checkOut;
        $attendance->status = $validated['status'];
        $attendance->notes = $validated['notes'] ?? null;
        $attendance->marked_by = auth()->id();

        $attendance->save();

        return redirect()
            ->route('admin.attendance.index')
            ->with('success', 'Attendance updated successfully!');
    }
}
