<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Employee::with('department');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $employees = $query->paginate(25);
        $departments = Department::all();

        return view('admin.pages.employees.index', compact('employees', 'departments'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees,email',
            'salary' => 'required|numeric|min:1',
            'joining_date' => 'required|date|before:today',
            'department_id' => 'required|exists:departments,id'
        ]);

        Employee::create($request->all());
        return redirect()->route('employees.index')->with('success', 'Employee created.');
    }




    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $data['detail'] = Employee::with('department')->findOrFail($id);
            $data['departments'] = Department::all();

            $response['value'] = (string)View::make('admin.pages.employees.edit', $data);
            $response['code'] = 200;
            $response['success'] = true;
            $response['msg'] = 'Employee detail received';
        } catch (\Exception $e) {
            $response['code'] = 400;
            $response['success'] = false;
            $response['msg'] = handleExceptionMessage($e);
        }
        return response()->json($response);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => [
                'required',
                'email',
                Rule::unique('employees')->ignore($employee->id),
            ],
            'salary' => 'required|numeric|min:1',
            'joining_date' => 'required|date|before:today',
            'department_id' => 'required|exists:departments,id'
        ]);

        $employee->update($request->all());

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
