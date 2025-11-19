<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Branche;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AttendanceRecordController extends Controller
{

    public function index()
    {

        $query = request();
        $records = AttendanceRecord::whereHas('subscriber', function ($q) use ($query) {
            $q->filter($query->only(
                [
                    'SearchByCode',
                    'SearchByName',
                    'SearchByPhone',
                    'SearchByBranch'
                ]
            ));
        })->paginate(20);
        $Total = $records->total();

        $branches = Branche::pluck('name', 'id');

        return view('dashboard.attendanceRecord.index', compact('records', 'branches', 'Total'));
    }

    public function recordSearch(Request $request)
    {
        //* Delete Cache if found
        if (Cache::has('AttendanceRecordsubscriber_id')) {
            Cache::forget('AttendanceRecordsubscriber_id');
        }

        //* get the subscriber
        $subscriber = Subscriber::where(function ($query) use ($request) {
            if ($request->filled('search_code')) {
                $query->orWhere('code', $request->search_code);
            } else if ($request->filled('search_phone')) {
                $query->orWhere('phone', $request->search_phone);
            } else {
                $query->whereRaw('1 = 0');
            }
        })->first();


        //* Success
        if ($subscriber) {
            //* Create Cahe AttendanceRecordsubscriber_id
            Cache::put('AttendanceRecordsubscriber_id', $subscriber->id, now()->addMinutes(10));
            return response()->json([
                'exists' => true,
                'message' => "founded [$subscriber->name] you have 10 minutes to create record",
            ]);
        }
        return response()->json([
            'exists' => false,
            'message' => 'Not founded'
        ]);
    }

    public function createRecord(Request $request)
    {
        try {
            // Retrieve subscriber ID from cache and input criteria
            $subscriber = Subscriber::where('id', Cache::get('AttendanceRecordsubscriber_id'))
                ->where(function ($query) use ($request) {
                    $query->where('code', $request->post('search_code'))
                        ->orWhere('phone', $request->post('search_phone'));
                })
                ->first();

            

            //* Delete Cache if found
            if (Cache::has('AttendanceRecordsubscriber_id')) {
                Cache::forget('AttendanceRecordsubscriber_id');
            }

            if ($subscriber) {

                $records = $subscriber->attendanceRecords()->orderBy('date_time', 'desc')->first();
                if ($records->date_time == now()->format('Y-m-d')) {
                    return response()->json([
                        'status' => "create rejected",
                        'message' => "founded [$subscriber->name] already have record",
                    ]);
                }

                $attendanceRecord = new AttendanceRecord();
                $attendanceRecord->subscriber_id = $subscriber->id;
                $attendanceRecord->date_time = now();
                $attendanceRecord->branches_id = $subscriber->branche_id;
                $attendanceRecord->save();

                $subscriptions = $subscriber
                    ->standardSubscriptions()
                    ->wherePivot('is_active', 1)
                    ->first();

                $currentAttendans = $subscriptions->pivot->AttendanceLessons;
                $next = $currentAttendans + 1;
                $subscriptions->pivot->update([
                    'AttendanceLessons' => $next,
                ]);
                return response()->json([
                    'status' => "create accepted",
                    'message' => "Record created successfully",
                ]);
            }

            return response()->json([
                'status' => "create rejected",
                'message' => 'Subscriber not found',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => "Error Server 500",
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
