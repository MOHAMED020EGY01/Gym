<?php

namespace App\Http\Controllers\Dashboard\Branche;

use App\Http\Controllers\Controller;
use App\Models\Branche;
use App\Models\Employee;
use Illuminate\Http\Request;

class BrancheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with(['branche'])
        ->select('id','name','branche_id')
        ->get();

        $branches = Branche::select('id','name')
        ->with('Subscribers')
        ->withCount('Subscribers as SubNumber')
        ->orderBy('created_at', 'desc')->get();

        return view('dashboard.branches.index', compact('employees', 'branches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        Branche::create([
            'name' => $request->name,
        ]);
        return redirect()->back()->with('success', 'Branch created successfully!');
    }

    public function update(Request $request, Branche $branche)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $branche->update([
            'name' => $request->name,
        ]);
        return redirect()->back()->with('success', 'Branch updated successfully!');
    }


    public function destroy(Branche $branche)
    {
        if($branche->subscribers()->count() > 0 ){
            return redirect()->back()->with('error', 'Cannot delete branch with associated subscribers.');
        }
        if($branche->employees()->count() > 0 ){
            return redirect()->back()->with('error', 'Cannot delete branch with associated employees.');
        }
        if($branche->attendanceRecords()->count() > 0){
            return redirect()->back()->with('error', 'Cannot delete branch with associated attendance records.');
        }
        $branche->delete();
        return redirect()->back()->with('success', 'Branch deleted successfully!');
    }
}
