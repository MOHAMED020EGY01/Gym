<?php

namespace App\Service;


use App\Repositories\SubscriberRepository;
use App\Support\ApiResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AttendanceRecordService
{
    protected $subs;

    public function __construct(SubscriberRepository $subs)
    {
        $this->subs = $subs;
    }

    /**
     * Summary of search
     * @param mixed $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search($request)
    {
        $sessionKey = $request->session()->getId();
        $lock = $this->lookRequest($sessionKey, "search_attendance_lock");

        try {
            $cacheKey = "attendance_subscriber_{$sessionKey}";

            $subscriber = $this->subs->findBySearchAttendance(
                $request->search_code,
                $request->search_phone
            );

            if (!$subscriber) {
                return ApiResponse::error("Subscriber not found", 404);
            }

            Cache::put($cacheKey, $subscriber->id, now()->addMinutes(10));
        } catch (\Throwable $e) {
            return ApiResponse::error($e->getMessage(), 500);
        } finally {
            $lock->release();
        }

        return ApiResponse::success("Subscriber [$subscriber->name] found");
    }

    /**
     * Summary of createRecord
     * @param mixed $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createRecord($request)
    {
        $sessionKey = $request->session()->getId();
        $cacheKey = "attendance_subscriber_{$sessionKey}";

        //* lock
        $lock = $this->lookRequest($sessionKey, "attendance_lock");
        Log::info($request->all());
        try {
            //* Get Subscriber && check if found or no 
            $subscriber_id = Cache::get($cacheKey);
            $subscriber = $this->subs->findForAttendance(
                $subscriber_id,
                $request->search_code,
                $request->search_phone
            );

            if (!$subscriber) {
                return ApiResponse::error('Subscriber not found', 404);
            }

            //* Check the when Join
            if ($request->date_time == null) {
                $lastRecord = $subscriber->attendanceRecords()->latest('date_time')->first();
                if ($lastRecord && $lastRecord->date_time == now()->format('Y-m-d')) {
                    return ApiResponse::error("Already has attendance today", 400);
                }
            } else {
                $lastRecord = $subscriber->attendanceRecords()->get();
                foreach ($lastRecord as $record) {
                    if ($record->date_time == $request->date_time) {
                        return ApiResponse::error("Already has attendance today", 400);
                    }
                }
            }

            //* Check if have standard Active or no 
            $active = $subscriber->standardSubscriptions()
                ->wherePivot('is_active', 1)->first();
            if (!$active) {
                return ApiResponse::error("Subscriber has no active subscription", 400);
            }
            Log::info("active",['active' => $active]);
            Log::info($active->name);
            //* Create Attendance Records
            $record = $subscriber->attendanceRecords()->create([
                "date_time" => $request->date_time ?: now()->format('Y-m-d'),
                "branche_id" => $request->branch_id ?: $subscriber->branche_id,
                'standardRecord'=> $active->name
            ]);

            //* Update the AttendanceLessons
            $active->pivot->increment('AttendanceLessons');

            //* Clear the cache
            Cache::forget($cacheKey);

            //* Send Data
            return ApiResponse::success(
                "Attendance record created",
                201,
                [
                    "code" => $subscriber->code,
                    "gender" => $subscriber->Gender,
                    "name" => $subscriber->name,
                    "phone" => $subscriber->phone,
                    "branche" => $subscriber->branche->name,
                    "join_in" => $record->date_time,
                ],
            );
            //* unlock Request 
        } finally {
            $lock->release();
        }
    }

    private function lookRequest($sessionKey, $nameCacheLook)
    {

        $lock = Cache::lock("{$nameCacheLook}_{$sessionKey}", 5);

        if (!$lock->get()) {
            return ApiResponse::error('Another request is being processed', 429);
        }
        return $lock;
    }
}
