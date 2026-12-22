
@extends('admin.layouts.app')

@section('title', 'Staff Management')

@section('content')

<div class="space-y-6">

    <!-- Page Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-stone-800">
                Staff Management
            </h2>
            <p class="text-stone-500 text-sm mt-1">
                Manage your shop employees and their accounts.
            </p>
        </div>

        <a href="{{ route('admin.staff.create') }}"
           class="inline-flex justify-center items-center bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-lg font-semibold shadow-sm">
            + Add Staff
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Staff Statistics -->
        
    <!-- Staff Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

        <!-- Total Staff -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-200">
            <p class="text-sm text-stone-500 font-medium">Total Staff</p>
            <div class="flex items-center gap-3 mt-3">
                <div class="bg-orange-100 text-orange-600 p-3 rounded-lg">
                    👥
                </div>
                <h3 class="text-3xl font-bold text-stone-800">
                    {{ $totalStaff }}
                </h3>
            </div>
        </div>

        <!-- Active Staff -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-200">
            <p class="text-sm text-stone-500 font-medium">Active Staff</p>
            <div class="flex items-center gap-3 mt-3">
                <div class="bg-green-100 text-green-600 p-3 rounded-lg">
                    ✓
                </div>
                <h3 class="text-3xl font-bold text-green-600">
                    {{ $activeStaff }}
                </h3>
            </div>
        </div>

        <!-- Inactive Staff -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-200">
            <p class="text-sm text-stone-500 font-medium">Inactive Staff</p>
            <div class="flex items-center gap-3 mt-3">
                <div class="bg-red-100 text-red-600 p-3 rounded-lg">
                    !
                </div>
                <h3 class="text-3xl font-bold text-red-600">
                    {{ $inactiveStaff }}
                </h3>
            </div>
        </div>

    </div>


    <!-- Search -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-stone-200">
        <form method="GET" action="{{ route('admin.staff.index') }}"
              class="flex flex-col sm:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Search by staff name or email..."
                class="flex-1 border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none"
            >

            <button type="submit"
                    class="bg-stone-800 hover:bg-stone-700 text-white px-6 py-3 rounded-lg font-medium">
                Search
            </button>

            @if($search)
                <a href="{{ route('admin.staff.index') }}"
                   class="border border-stone-300 hover:bg-stone-100 px-6 py-3 rounded-lg text-center">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <!-- Staff Table -->
    <div class="bg-white rounded-xl shadow-sm border border-stone-200 overflow-hidden">

        <div class="p-5 border-b border-stone-200">
            <h3 class="font-bold text-lg text-stone-800">
                Staff Members
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-stone-50 text-stone-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Staff Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Joined Date</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Actions</th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse($staff as $member)
                        <tr class="hover:bg-stone-50">

                            <td class="px-6 py-4 text-stone-500">
                                #{{ $member->id }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-stone-800">
                                {{ $member->name }}
                            </td>

                            <td class="px-6 py-4 text-stone-600">
                                {{ $member->email }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ ucfirst($member->role) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-stone-500">
                                {{ $member->created_at?->format('d M Y') ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($member->is_active)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Active
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-3">

                                    <a href="{{ route('admin.staff.edit', $member->id) }}"
                                       class="text-blue-600 hover:text-blue-800 font-semibold">
                                        Edit
                                    </a>
                                    <form method="POST"
                                        action="{{ route('admin.staff.toggleStatus', $member->id) }}"
                                        onsubmit="return confirm('Are you sure you want to change this staff status?');">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="{{ $member->is_active
                                                ? 'text-red-600 hover:text-red-800'
                                                : 'text-green-600 hover:text-green-800' }} font-semibold">

                                            {{ $member->is_active ? 'Deactivate' : 'Activate' }}

                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.staff.destroy', $member->id) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this staff member?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800 font-semibold">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-stone-500">
                                <div class="text-4xl mb-3">👥</div>
                                <p class="font-semibold text-stone-700">
                                    No staff members found.
                                </p>
                                <p class="text-sm mt-1">
                                    Add your first staff member to get started.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-5 border-t border-stone-200">
            {{ $staff->links() }}
        </div>

    </div>

</div>

@endsection
