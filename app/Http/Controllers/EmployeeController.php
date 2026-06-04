<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;
        $departments = $company ? $company->departments : collect();
        $employees = $company ? $company->employees : collect();
        return view('game.hr', compact('departments', 'employees', 'company'));
    }

    public function hire(Request $request)
    {
        $company = Auth::user()->company;
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'salary' => 'required|numeric|min:2000|max:50000',
        ]);

        if ($company->cash < $request->salary) {
            return back()->with('error', 'Not enough cash to hire this employee.');
        }

        Employee::create([
            'company_id' => $company->id,
            'name' => $request->name,
            'role' => $request->role,
            'salary' => $request->salary,
            'morale' => 80,
            'productivity' => 75,
            'burnout' => 0,
        ]);

        $company->employee_count = $company->employees()->count();
        $company->save();

        return back()->with('event_message', '✅ Hired ' . $request->name . ' as ' . $request->role);
    }

    public function fire($id)
    {
        $company = Auth::user()->company;
        $employee = Employee::where('company_id', $company->id)->findOrFail($id);
        $name = $employee->name;
        $employee->delete();

        $company->employee_count = $company->employees()->count();
        $company->save();

        return back()->with('event_message', '🔴 ' . $name . ' has been terminated.');
    }
}
