<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Http\Requests\StaffRequest;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::all();
        return view('staff.index', compact('staff'));
    }

    public function adminIndex()
    {
        $staff = Staff::all();
        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        return view('admin.staff.create');
    }

    public function store(StaffRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('staff', 'public');
        }
        Staff::create($data);
        return redirect()->route('admin.staff.index')->with('success', 'Staff added.');
    }

    public function edit(Staff $staff)
    {
        return view('admin.staff.edit', compact('staff'));
    }

    public function update(StaffRequest $request, Staff $staff)
    {
        $data = $request->validated();
        if ($request->hasFile('photo')) {
            if ($staff->photo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($staff->photo);
            }
            $data['photo'] = $request->file('photo')->store('staff', 'public');
        }
        $staff->update($data);
        return redirect()->route('admin.staff.index')->with('success', 'Staff updated.');
    }

    public function destroy(Staff $staff)
    {
        if ($staff->photo) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($staff->photo);
        }
        $staff->delete();
        return redirect()->route('admin.staff.index')->with('success', 'Staff deleted.');
    }
}