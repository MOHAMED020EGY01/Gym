<?php

namespace App\Http\Controllers\Dashboard\StandardSubscription;

use App\Http\Controllers\Controller;
use App\Models\StandardSubscription;
use Illuminate\Http\Request;

class StandardSubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $StandardSubscriptions = StandardSubscription::
            select('id','name','price','duration','lessons','duration_unit')
            ->orderBy('id', 'desc')
            ->paginate(9);
        return view('dashboard.StandardSubscription.index', compact('StandardSubscriptions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' =>'required|string',
            'price'=>'required|numeric',
            'lessons'=>'required|numeric',
            'duration_unit'=>'required|in:day,week,month,year',
            'duration'=>'required|numeric'
        ]);
        StandardSubscription::create($request->all());
        return redirect()->route('standardSubscription.index')
        ->with('success', 'Standard Subscription created successfully');
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' =>'required|string',
            'price'=>'required|numeric',
            'lessons'=>'required|numeric',
            'duration_unit'=>'required|in:day,week,month,year',
            'duration'=>'required|numeric'
        ]);
        $StandardSubscription = StandardSubscription::findOrFail($id);
        $StandardSubscription->update($request->all());
        return redirect()->route('standardSubscription.index')
        ->with('success', 'Standard Subscription updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $StandardSubscription = StandardSubscription::findOrFail($id);
        $StandardSubscription->delete();
        return redirect()->route('standardSubscription.index')
        ->with('success', 'Standard Subscription deleted successfully');
    }
}
