<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\StandardSubscription;
use Illuminate\Http\Request;
use App\Models\Subscriber as ModelsSubscriber;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class PayController extends Controller
{
    
    //  فاكشن هذه بتعمل ايه ؟
    public function allPlan($subscriberId)
    {
        $subscriber = ModelsSubscriber::
        with('standardSubscriptions')
        ->findOrFail($subscriberId);
        $standardSubscriptions = StandardSubscription::all();
        return view('dashboard.subscriber.subscriberToPlan.subscribeToPlan'
        , compact('subscriber', 'standardSubscriptions'));
    }

    public function addStandardSubscription(Request $request)
    {
        $subscription = StandardSubscription::find($request->standardSubscription_id);
        try {
            $request->validate([
                'standardSubscription_id' => 'required|exists:standard_subscriptions,id',
                'subscriber_id' => 'required|exists:subscribers,id',
                'start_date' => 'required|date',
                'paid' => [
                    'nullable',
                    'numeric',
                    function ($attribute, $value, $fail) use ($subscription) {
                        
                        if ($subscription && ($value > $subscription->price)) {
                            $fail('The paid amount cannot exceed the actual subscription price.');
                        }
                    }
                ],
            ]);

            $subscriber = ModelsSubscriber::findOrFail($request->subscriber_id);
            $standardSubscription = StandardSubscription::findOrFail($request->standardSubscription_id);

            $startDate = Carbon::parse($request->start_date);
            $endDate = match ($standardSubscription->duration_unit) {
                'day' => $startDate->copy()->addDays($standardSubscription->duration),
                'month' => $startDate->copy()->addMonths($standardSubscription->duration),
                'year' => $startDate->copy()->addYears($standardSubscription->duration),
                'week' => $startDate->copy()->addWeeks($standardSubscription->duration),
                default => null,
            };

            //Check
            $conflict = $subscriber->standardSubscriptions()
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereRaw('`std_sb_fkeys`.`start_date` < ?', [$endDate])
                      ->whereRaw('`std_sb_fkeys`.`end_date` > ?', [$startDate]);
            })
            ->exists();

            if ($conflict) {
                return redirect()->back()->with('error', 'There is a conflicting subscription in this period.');
            }


            if (!$endDate) {
                return redirect()->back()->with('error', 'Invalid duration unit.');
            }

            // التحقق من وجود اشتراك نشط آخر
            $existingActive = $subscriber->standardSubscriptions()
                ->wherePivot('is_active', true)
                ->wherePivot('end_date', '>', now())
                ->exists();

            // التحقق من تداخل الفترات مع اشتراكات سابقة
            $conflict = $subscriber->standardSubscriptions()
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->where(function ($q) use ($startDate, $endDate) {
                        $q->where('start_date', '<', $endDate)
                            ->where('end_date', '>', $startDate);
                    });
                })
                ->exists();

            if ($conflict) {
                return redirect()->back()->with('error', 'There is a conflicting subscription in this period.');
            }

            $is_active = false;

            // جعل الاشتراك نشط فقط إذا كان اليوم هو تاريخ البدء، ولا يوجد اشتراك نشط آخر
            if ($startDate->isSameDay(now()) && !$existingActive) {
                $is_active = true;
            }

            $subscriber->standardSubscriptions()->attach($standardSubscription->id, [
                'is_active' => $is_active,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'paid' => $request->paid ?? 0,
            ]);

            return redirect()->back()->with('success', 'Subscription added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to add subscription: ' . $e->getMessage());
        }
    }


    //----------------------Edit Standard Subscription Price-------------------------------------
    public function editStandardSubscription(Request $request, $subscriber)
    {
        $subscriber = ModelsSubscriber::with('standardSubscriptions')->findOrFail($subscriber);
        $StandardSubscription = StandardSubscription::find($request->standard_subscription_id);
        $paid = $subscriber->standardSubscriptions()->wherePivot('standard_subscription_id', $StandardSubscription->id)->first()->pivot->paid;
        $total = $paid + $request->paid;

        $request->validate(rules: [
            'paid' => [
                'nullable',
                'numeric',
                function ($attribute, $value, $fail) use ($StandardSubscription ,$total ) {
                    if ($StandardSubscription && $total > $StandardSubscription->price) {
                        $fail('The paid amount cannot exceed the actual subscription price.');
                    }
                }
            ],
        ]);


        if (!$subscriber->standardSubscriptions()->wherePivot('standard_subscription_id', $StandardSubscription->id)->exists()) {
            return redirect()->back()->with('error', 'Subscription not found for this subscriber.');
        }

        $activeSubscription = $subscriber->standardSubscriptions()
            ->wherePivot('is_active', true)
            ->wherePivot('end_date', '>', now())
            ->wherePivot('standard_subscription_id', '!=', $StandardSubscription->id)
            ->first();



        $is_active = false;
        $paid = $total ?? 0;
        if ($paid > 0 && !$activeSubscription) {
            $is_active = true;
        }

        $subscriber->standardSubscriptions()->updateExistingPivot(
            $StandardSubscription->id,
            [
                'paid' => $paid,
                'is_active' => $is_active,
            ]
        );

        return redirect()->back()->with('success', 'Subscription updated successfully.');
    }


    //Model load Add Standard Subscription
    public function addStandardSubscriptionModal($subscriberId)
    {
        $standardSubscriptions = StandardSubscription::all();
        $subscriber = ModelsSubscriber::with('standardSubscriptions')->findOrFail($subscriberId);

        return view('dashboard.subscriber.subscriberToPlan.modal.ModalAddPlan',[
            'standardSubscriptions'=>$standardSubscriptions,
            'subscriber'=>$subscriber,
        ]);
    }

    // Model load Edit Standard Subscription
    public function editStandardSubscriptionModal($subscriberId,$id)
    {
        $standardSubscription = StandardSubscription::findOrFail($id);
        $subscriber = ModelsSubscriber::with('standardSubscriptions')->findOrFail($subscriberId);
        return view('dashboard.subscriber.subscriberToPlan.modal.ModalEditPlan', compact('standardSubscription','subscriber'));
    }
}
