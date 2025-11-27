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

    public function search($request)
    {
        $sessionKey = $request->session()->getId();
        $lock = Cache::lock("search_attendance_lock_{$sessionKey}", 5);
        if (!$lock->get()) {
            return ApiResponse::error('Another request is being processed', 429);
        }

        try {
            $sessionKey = $request->session()->getId();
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

    public function createRecord($request)
    {
        //* lock
        $sessionKey = $request->session()->getId();
        $cacheKey = "attendance_subscriber_{$sessionKey}";

        $lock = Cache::lock("attendance_lock_{$sessionKey}", 5);

        if (!$lock->get()) {
            return ApiResponse::error('Another request is being processed', 429);
        }
        Log::info($request->all());
        try {
            $subscriber_id = Cache::get($cacheKey);

            $subscriber = $this->subs->findForAttendance(
                $subscriber_id,
                $request->search_code,
                $request->search_phone
            );
            Log::info("subscriber",["subscriber",$subscriber]);
            if (!$subscriber) {
                return ApiResponse::error('Subscriber not found', 404);
            }

            //* active standard Subscriptions
            $active = $subscriber->standardSubscriptions()
                ->wherePivot('is_active', 1)->first();
            Log::info("active",["active",$active]);
            if (!$active) {
                Log::info("Subscriber has no active subscription");
                return ApiResponse::error("Subscriber has no active subscription", 400);
            }
            Log::info("after",["after",$active]);
            $lastRecord = $subscriber->attendanceRecords()->latest('date_time')->first();

            if ($lastRecord && $lastRecord->date_time == now()->format('Y-m-d')) {
                return ApiResponse::error("Already has attendance today", 400);
            }
            Log::info("lastRecord",["lastRecord",$request->branch_id]);
            Log::info("sRecord",["sRecord",$subscriber->branche_id]);
            Log::info("if",["if",($request->branch_id ?: $subscriber->branche_id)]);


            $record = $subscriber->attendanceRecords()->create([
                "date_time" => $request->date_time ?: now()->format('Y-m-d'),
                "branche_id" => $request->branch_id ?: $subscriber->branche_id,
            ]);

            $active->pivot->increment('AttendanceLessons');

            Cache::forget($cacheKey);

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

        } finally {
            $lock->release();
        }
    }
}
