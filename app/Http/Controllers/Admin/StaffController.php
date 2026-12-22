<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class StaffController extends Controller
{
    // Display all staff members
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $staff = User::where('role', 'staff')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalStaff = User::where('role', 'staff')->count();

        $activeStaff = User::where('role', 'staff')
            ->where('is_active', true)
            ->count();

        $inactiveStaff = User::where('role', 'staff')
            ->where('is_active', false)
            ->count();

        return view('admin.staff.index', compact(
            'staff',
            'search',
            'totalStaff',
            'activeStaff',
            'inactiveStaff'
        ));
    }

    // Show create staff form
    public function create()
    {
        return view('admin.staff.create');
    }

    // Save new staff member
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'staff',
            'loyalty_points' => 0,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member added successfully!');
    }

    // Show edit staff form
    public function edit(string $id)
    {
        $staff = User::where('role', 'staff')->findOrFail($id);

        return view('admin.staff.edit', compact('staff'));
    }

    // Update staff information
    public function update(Request $request, string $id)
    {
        $staff = User::where('role', 'staff')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $staff->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $staff->name = $validated['name'];
        $staff->email = $validated['email'];

        if (!empty($validated['password'])) {
            $staff->password = $validated['password'];
        }

        $staff->save();

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member updated successfully!');
    }

    // Delete staff member
    public function destroy(string $id)
    {
        $staff = User::where('role', 'staff')->findOrFail($id);

        $staff->delete();

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member deleted successfully!');
    }

    // Activate or deactivate staff member
    public function toggleStatus(string $id)
    {
        $staff = User::where('role', 'staff')->findOrFail($id);

        $staff->is_active = !$staff->is_active;
        $staff->save();

        $message = $staff->is_active
            ? 'Staff member activated successfully!'
            : 'Staff member deactivated successfully!';

        return redirect()
            ->route('admin.staff.index')
            ->with('success', $message);
    }
}
