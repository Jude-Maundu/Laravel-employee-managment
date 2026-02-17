<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */

  public function index(Request $request)
{
    $search = $request->search;
    $department = $request->department;
    $sort = $request->sort;

    $query = Employee::query();

    if ($search) {
        $query->where('name', 'like', "%$search%")
              ->orWhere('email', 'like', "%$search%");
    }

    if ($department) {
        $query->where('department', $department);
    }

    if ($sort === 'high') {
        $query->orderBy('salary', 'desc');
    } elseif ($sort === 'low') {
        $query->orderBy('salary', 'asc');
    }

    $employees = $query->paginate(5);

    $totalEmployees = Employee::count();
    $totalSalary    = Employee::sum('salary');
    $highestSalary  = Employee::max('salary');
    $lowestSalary   = Employee::min('salary');

    $topEmployees = Employee::orderBy('salary','desc')
                            ->limit(5)
                            ->get();

    $departments = Employee::distinct()->pluck('department')->toArray();

    return view('dashboard', compact(
        'employees',
        'totalEmployees',
        'totalSalary',
        'highestSalary',
        'lowestSalary',
        'topEmployees',
        'departments'
    ));
}


/**
 * Show the form for creating a new resource.
 */
public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'department' => 'required|string|max:255',
            'salary' => 'required|integer|min:0',
            'hired_date' => 'required|date',
        ]);

        Employee::create($validated);

        return redirect('/dashboard')->with('success', 'Employee added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        return view('edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'department' => 'required|string|max:255',
            'salary' => 'required|integer|min:0',
            'hired_date' => 'required|date',
        ]);

        $employee->update($validated);

        return redirect('/dashboard')->with('success', 'Employee updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect('/dashboard')->with('success', 'Employee deleted successfully!');
    }
}
