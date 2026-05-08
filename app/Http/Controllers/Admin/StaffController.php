<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $staffs = Staff::paginate(15);
        return view('admin.staffs.index', compact('staffs'));
    }

    public function create()
    {
        return view('admin.staffs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialist' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'working_days' => 'required|array',
            'working_start' => 'required|date_format:H:i',
            'working_end' => 'required|date_format:H:i',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('staffs', 'public');
        }

        Staff::create($validated);

        return redirect()->route('admin.staffs.index')
            ->with('success', 'Staff berhasil ditambahkan');
    }

    public function edit(Staff $staff)
    {
        return view('admin.staffs.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialist' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'working_days' => 'required|array',
            'working_start' => 'required|date_format:H:i',
            'working_end' => 'required|date_format:H:i',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('staffs', 'public');
        }

        $staff->update($validated);

        return redirect()->route('admin.staffs.index')
            ->with('success', 'Staff berhasil diperbarui');
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();

        return redirect()->back()
            ->with('success', 'Staff berhasil dihapus');
    }
}
