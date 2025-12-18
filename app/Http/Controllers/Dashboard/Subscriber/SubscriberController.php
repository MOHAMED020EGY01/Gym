<?php

namespace App\Http\Controllers\Dashboard\Subscriber;

use App\Http\Controllers\Controller;
use App\Models\Branche;
use App\Models\Subscriber;
use App\Service\SubscriberService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SubscriberController extends Controller
{
    private $subscriber;
    public function __construct(SubscriberService $subscriberService)
    {
        $this->subscriber = $subscriberService;

    }
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $branche = Branche::with(['Subscribers'])->findOrFail($id);
        $gender = Subscriber::GENDER;

        $subscribersQuery = Subscriber::where('branche_id', $id);
        $subscribersAll = $subscribersQuery->count();

        $subscribersQuery->filter(request()->only(['SearchByName', 'SearchByPhone', 'SearchByGender', 'SearchByCode']));
        $subscribers = $subscribersQuery->orderBy('created_at', 'desc')->paginate(10);
        $subscribersInPage = $subscribers->count();
        return view('dashboard.subscriber.index', compact('branche', 'subscribers', 'subscribersInPage', 'subscribersAll', 'gender'));
    }


    public function store(Request $request, Branche $branche)
    {
        if ($request->ajax()) {
            return $this->subscriber->store(request()->only(['name', 'phone', 'Gender']), $branche->id);
        }
        return redirect()->route('subscriber.index', $branche->id);

    }

    /**
     * Summary of update
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Subscriber $subsciber
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        Log::info("ID: " . $id);
        if ($request->ajax()) {
            return $this->subscriber->update($request->only(['name', 'phone', 'Gender']), $id);
        }
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request, $id)
    {
        if ($request->ajax()) {
            return $this->subscriber->delete($id);
        }
        return redirect()->back();
    }


    public function members()
    {
        $subscribersQuery = Subscriber::query();
        $subscribersAll = $subscribersQuery->count();
        $branches = Branche::pluck('name', 'id');
        $gender = Subscriber::GENDER;

        $subscribersQuery->filter(request()->only(['SearchByName', 'SearchByPhone', 'SearchByGender', 'SearchByCode','SearchByBranch']));

        $subscribers = $subscribersQuery->with(['branche'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard.subscriber.members.index', compact('subscribers', 'subscribersAll', 'branches', "gender"));
    }

    public function show($id)
    {
        $subscriber = Subscriber::with(['branche','AttendanceRecords'])->findOrFail($id);
        return response()->json([
            'status' => true,
            'name' => $subscriber->name,
            'phone' => $subscriber->phone,
            'branche' => $subscriber->branche->name,
            'AttendanceRecords' => $subscriber->AttendanceRecords()->with("branche")->get(),
        ]);
    }
}
