<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Department::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $departments = $query->get();

        return view('admin.pages.department.index', compact('departments'));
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
        'name' => 'required|unique:departments,name'
    ]);

    Department::create($request->only('name'));

    return redirect()->route('department.index')->with('success', 'Department created.');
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
            $data['detail'] = Department::findOrFail($id);

            $response['value'] = (string)View::make('admin.pages.department.edit', $data);
            $response['code'] = 200;
            $response['success'] = true;
            $response['msg'] = 'department detail received';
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
    $department = Department::findOrFail($id);

    $request->validate([
        'name' => [
            'required',
            Rule::unique('departments')->ignore($department->id),
        ],
    ]);

    $department->update($request->only('name'));

    return redirect()->route('department.index')
        ->with('success', 'Department updated.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $department = Department::findOrFail($id);

    $department->employees()->delete();

    $department->delete();

    return redirect()->route('department.index')
        ->with('success', 'Department and related employees deleted successfully.');
}

}
