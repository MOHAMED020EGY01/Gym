<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArrendanceRecord\CreateRecordRequest;
use App\Http\Requests\ArrendanceRecord\SearchRequest;
use App\Models\AttendanceRecord;
use App\Models\Branche;
use App\Service\AttendanceRecordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AttendanceRecordController extends Controller
{

    public function index(Request $request)
    {

        $query = request();
        Log::info("date_time", ['request' => $query->all()]);
        $records = AttendanceRecord::with(['subscriber','branche'])->whereHas('subscriber', function ($q) use ($query) {
            $q->filter($query->only(
                [
                    'SearchByCode',
                    'SearchByName',
                    'SearchByPhone',
                ]
            ));
        })->where('date_time', '=', $query->date_time)->paginate(20);
        $Total = $records->total();
        $branches = Branche::pluck('name', 'id');
        if ($query->ajax()) {
            return response()->json([
                "records" => $records,
                "Total" => $Total,
            ]);
        }
        return view('dashboard.attendanceRecord.index', compact('records', 'branches', 'Total'));
    }

    public function recordSearch(SearchRequest $request, AttendanceRecordService $service)
    {
        return $service->search($request);
    }

    public function createRecord(CreateRecordRequest $request, AttendanceRecordService $service)
    {
        return $service->createRecord($request);
    }
}
