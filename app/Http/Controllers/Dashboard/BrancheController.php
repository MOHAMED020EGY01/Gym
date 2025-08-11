<?php

namespace App\Http\Controllers\Dashboard;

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
}
