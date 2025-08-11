<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Branche;
use App\Models\Subscriber as ModelsSubscriber;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class Subscriber extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $branches = Branche::all();
        $query = request();

        $subscribersQuery = ModelsSubscriber::where('branche_id', $id);
        $subscribersAll = $subscribersQuery->count();
        if ($query->has('name') && !empty($query->query('name'))) {
            $subscribersQuery->where('name', 'like', "%{$query->query('name')}%");
        }

        if ($query->has('phone') && !empty($query->query('phone'))) {
            $subscribersQuery->where('phone', 'like', "%{$query->query('phone')}%");
        }

        if ($query->has('Gender') && !empty($query->query('Gender'))) {
            $subscribersQuery->where('Gender', $query->query('Gender'));
        }
        if ($query->has('code') && !empty($query->query('code'))) {
            $subscribersQuery->where('code', $query->query('code'));
        }


        $subscribers = $subscribersQuery->paginate(10);
        $subscribersInPage = $subscribers->count();

        $branche  = Branche::with(['Subscribers'])->findOrFail($id);

        return view('dashboard.subscriber.index', compact('branche', 'branches', 'subscribers', 'subscribersInPage' ,'subscribersAll'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Branche $branche)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required|unique:subscribers,phone',
            'Gender' => 'required|in:male,female',
        ]);
        do {
            $code = random_int(1000, 9999);
        } while (ModelsSubscriber::where('code', $code)->exists());

        ModelsSubscriber::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'Gender' => $request->Gender,
            'code' =>  $code,
            'branche_id' => $branche->id,
        ]);
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id, string $branche)
    {
        $subsciber = ModelsSubscriber::with(['branche', 'AttendanceRecords'])->findOrFail($id);
        $attendanceRecord = $subsciber->attendanceRecords;
        return view('dashboard.subscriber.show', compact('subsciber', 'attendanceRecord', 'branche'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $subsciber = ModelsSubscriber::findOrFail($id);
        //dd(Rule::unique('subscribers')->ignore($id, 'id')->where(fn ($query) => $query->whereNotNull('phone')),$id,$subsciber->id,$subsciber->name,$subsciber->phone,$subsciber->branche_id);
        $request->validate([
            'name' => 'required|string',
            'phone' =>'required|unique:subscribers,phone,'.$id.',id',
            'Gender' => 'required|in:male,female',
        ]);
        $subsciber->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'Gender' => $request->Gender,
        ]);
        return redirect()->route('subscriber',[$subsciber->branche_id])->with('success','Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(string $id)
    {
        $subsciber = ModelsSubscriber::findOrFail($id);
        $subsciber->delete();
        return redirect()->back();
    }
}
