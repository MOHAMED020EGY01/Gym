<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Branche;
use App\Models\Subscriber as ModelsSubscriber;
use App\Service\SubscriberService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class Subscriber extends Controller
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
        $gender = ModelsSubscriber::GENDER;

        $subscribersQuery = ModelsSubscriber::where('branche_id', $id);
        $subscribersAll = $subscribersQuery->count();

        $subscribersQuery->filter(request()->only(['SearchByName', 'SearchByPhone', 'SearchByGender', 'SearchByCode']));
        $subscribers = $subscribersQuery->orderBy('created_at', 'desc')->paginate(10);
        $subscribersInPage = $subscribers->count();
        return view('dashboard.subscriber.index', compact('branche', 'subscribers', 'subscribersInPage', 'subscribersAll', 'gender'));
    }


    public function allMembers()
    {
        $subscribersQuery = ModelsSubscriber::query();
        $subscribersAll = $subscribersQuery->count();
        $branches = Branche::pluck('name', 'id');
        $gender = ModelsSubscriber::GENDER;

        $subscribersQuery->filter(request()->only(['SearchByName', 'SearchByPhone', 'SearchByGender', 'SearchByCode','SearchByBranch']));

        $subscribers = $subscribersQuery->with(['branche'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('dashboard.subscriber.allSubscriber', compact('subscribers', 'subscribersAll', 'branches', "gender"));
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


    public function loadModelCreate($branche)
    {

        return view('dashboard.subscriber.model_index.ModelCreateSubscriber', [
            'branche' => $branche,
            'gender' => ModelsSubscriber::GENDER,
        ]);
    }
    public function loadModelEdit(ModelsSubscriber $subscriber)
    {
        return view('dashboard.subscriber.model_index.ModelEditSubscriber', [
            'gender' => ModelsSubscriber::GENDER,
            'subscriber' => $subscriber
        ]);
    }
    public function loadModelDelete(ModelsSubscriber $subscriber)
    {
        return view('dashboard.subscriber.model_index.ModelDeleteSubscriber', compact('subscriber'));
    }
}
