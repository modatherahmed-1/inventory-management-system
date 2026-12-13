<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\User;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::where('role', 'employee')->where('is_active', true)->latest()->paginate(10);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(StoreEmployeeRequest $request)
    {
        $validated = $request->validated();

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'employee',
            'is_active' => true,
        ]);

        return redirect()->route('employees.index')->with('success', 'تم إنشاء حساب الموظف بنجاح.');
    }

    public function edit(User $employee)
    {
        abort_if($employee->role !== 'employee', 404);

        return view('employees.edit', compact('employee'));
    }

    public function update(UpdateEmployeeRequest $request, User $employee)
    {
        abort_if($employee->role !== 'employee', 404);

        $validated = $request->validated();

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'تم تحديث بيانات الموظف بنجاح.');
    }

    public function destroy(User $employee)
    {
        abort_if($employee->role !== 'employee', 404);

        $employee->update(['is_active' => false]);

        return redirect()->route('employees.index')->with('success', 'تم نقل الموظف إلى الأرشيف بنجاح.');
    }

    public function archived()
    {
        $employees = User::where('role', 'employee')->where('is_active', false)->latest()->paginate(10);

        return view('employees.archived', compact('employees'));
    }

    public function restore(User $employee)
    {
        abort_if($employee->role !== 'employee', 404);

        $employee->update(['is_active' => true]);

        return redirect()->route('employees.archived')->with('success', 'تم استعادة حساب الموظف بنجاح.');

    }
}
