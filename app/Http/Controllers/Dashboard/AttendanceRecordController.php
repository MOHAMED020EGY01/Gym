<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Branche;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class AttendanceRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = request();
        $recordsQuery = AttendanceRecord::query();
        if ($query->has('branche') && !empty($query->query('branche'))) {
            $recordsQuery->where('branches_id', $query->query('branche'));
        }

        $recordsAll = $recordsQuery->count();
        $branches = Branche::select('id', 'name')->get();
        $records = $recordsQuery->with(['subscriber', 'branche'])->paginate(10);
        //dd($records);
        return view('dashboard.attendanceRecord.index', compact('records', 'branches', 'recordsAll'));
    }
    public function recordSearch(Request $request)
    {
        $subscriber = Subscriber::where(function ($query) use ($request) {
            if ($request->filled('search_code')) {
                $query->orWhere('code', $request->search_code);
            }
            if ($request->filled('search_phone')) {
                $query->orWhere('phone', $request->search_phone);
            }
        })->first();

        if ($subscriber) {
            return response()->json([
                'exists' => true,
                'message' => 'founded ' . $subscriber->name,
                'id' => $subscriber->id,
                'name' => $subscriber->name,
                'subscriber' => $subscriber,
                'branche_id' => $subscriber->branches_id
            ]);
        } else {
            return response()->json([
                'exists' => false,
                'message' => 'Not founded'
            ]);
        }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function createRecord(Request $request)
    {
        try {
            $subscriber = Subscriber::find($request->subscriber_id);
    
            if ($subscriber) {
                $attendanceRecord = new AttendanceRecord();
                $attendanceRecord->subscriber_id = $subscriber->id;
                $attendanceRecord->date_time = now();
                $attendanceRecord->branches_id = $request->branches_id;
                $attendanceRecord->save();
    
                return response()->json(['success' => true, 'message' => 'Record created successfully']);
            } else {
                return response()->json(['success' => false, 'message' => 'Subscriber not found']);
            }
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $branch)
    {

        AttendanceRecord::create([
            'date_time' => now()->format('Y-m-d H:i:s'),
            'subscriber_id' => $request->subscriber_id,
            'branches_id' => $branch,
        ]);
        return redirect()->route('attendanceRecord')->with('success', 'Attendance Record created successfully');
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
    public function edit(string $id)
    {
        //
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
