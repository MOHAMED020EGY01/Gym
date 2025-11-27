<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArrendanceRecord\CreateRecordRequest;
use App\Http\Requests\ArrendanceRecord\SearchRequest;
use App\Models\AttendanceRecord;
use App\Models\Branche;
use App\Service\AttendanceRecordService;



class AttendanceRecordController extends Controller
{

    public function index()
    {

        $query = request();
        $records = AttendanceRecord::with(['subscriber','branche'])->whereHas('subscriber', function ($q) use ($query) {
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

    public function recordSearch(SearchRequest $request, AttendanceRecordService $service)
    {
        return $service->search($request);
    }

    public function createRecord(CreateRecordRequest $request, AttendanceRecordService $service)
    {
        return $service->createRecord($request);
    }
}
