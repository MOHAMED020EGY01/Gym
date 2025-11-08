<?php

namespace App\Observers;

use App\Models\Subscriber;

class SubscriberObserver
{
    /**
     * Handle the Subscriber "creating" event.
     */
    public function creating(Subscriber $subscriber): void
    {
        do {
            $code = random_int(1000, 9999);
        } while (Subscriber::where('code', $code)->exists());

        $subscriber->code = $code;
    }

    /**
     * Handle the Subscriber "updated" event.
     */
    public function updated(Subscriber $subscriber): void
    {

    }

    /**
     * Handle the Subscriber "deleted" event.
     */
    public function deleted(Subscriber $subscriber): void
    {
        //
    }

    /**
     * Handle the Subscriber "restored" event.
     */
    public function restored(Subscriber $subscriber): void
    {
        //
    }

    /**
     * Handle the Subscriber "force deleted" event.
     */
    public function forceDeleted(Subscriber $subscriber): void
    {
        //
    }
}
