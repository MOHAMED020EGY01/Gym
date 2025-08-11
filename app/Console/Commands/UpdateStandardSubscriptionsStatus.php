<?php

namespace App\Console\Commands;

use App\Models\Subscriber;
use Illuminate\Console\Command;

class UpdateStandardSubscriptionsStatus extends Command
{
    protected $signature = 'update:standard-subscriptions';
    protected $description = 'Update the status of existing standard subscriptions based on the current date.';

    public function handle()
    {
        try {
            $subscribers = Subscriber::all();

            foreach ($subscribers as $subscriber) {
                $this->updateActiveSubscription($subscriber);
            }

            $this->info('Standard subscriptions statuses updated successfully.');
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }

    /**
     */
    private function updateActiveSubscription($subscriber)
    {
        $subscriber->standardSubscriptions()
            ->wherePivot('end_date', '<', now())
            ->wherePivot('is_active', true)
            ->each(function ($subscription) use ($subscriber) {
                $subscriber->standardSubscriptions()->updateExistingPivot($subscription->id, [
                    'is_active' => false,
                ]);
            });
        $nextActive = $subscriber->standardSubscriptions()
            ->wherePivot('start_date', '<=', now())
            ->wherePivot('end_date', '>', now())
            ->orderBy('pivot_start_date')
            ->first();

        if ($nextActive) {
            $subscriber->standardSubscriptions()->updateExistingPivot($nextActive->id, [
                'is_active' => true,
            ]);
        }
    }
}
