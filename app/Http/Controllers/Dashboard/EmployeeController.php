<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Branche;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with('branche')->get();
        
        return view('dashboard.employee.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $branches = Branche::select('id','name')->get();
        return view('dashboard.employee.create',[
            'branches'=>$branches,
            'type_salaries'=>Employee::TYPE_SALRY,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:15|unique:employees',
            'password' => 'required|string|max:15',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'branche_id' => 'nullable|exists:branches,id',
            'type_salary' => 'required|in:daily,weekly,monthly',
            'amount_due' => 'nullable|numeric',
        ]);
        $imageName = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName ='images/'.now()->format('Y-m-d_H-i-s') . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $request->merge(['image' => $imageName]);
        }
        Employee::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'image' => $imageName,
            'branche_id' => $request->branche_id ?? null,
            'type_salary' => $request->type_salary,
            'amount_due' => $request->amount_due,
        ]);

        return redirect()->route('employee.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
