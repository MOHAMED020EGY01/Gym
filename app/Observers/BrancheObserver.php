<?php

namespace App\Observers;

use App\Models\Branche;
use Illuminate\Support\Facades\Cache;

class BrancheObserver
{
    /**
     * Handle the Branche "created" event.
     */
    protected $afterCommit = true;


    public function created(Branche $branche): void
    {
        $this->refreshCache("system.branches.list");
    }

    /**
     * Handle the Branche "updated" event.
     */
    public function updated(Branche $branche): void
    {
        $this->refreshCache("system.branches.list");
    }

    /**
     * Handle the Branche "deleted" event.
     */
    public function deleted(Branche $branche): void
    {
        $this->refreshCache("system.branches.list");
    }

    /**
     * Handle the Branche "restored" event.
     */
    public function restored(Branche $branche): void
    {
        $this->refreshCache("system.branches.list");
    }

    /**
     * Handle the Branche "force deleted" event.
     */
    public function forceDeleted(Branche $branche): void
    {
        $this->refreshCache("system.branches.list");
    }

    //************* Helper Function  ***************//
    private function refreshCache($key): void
    {
        Cache::forget($key);
        Cache::rememberForever($key, fn () => Branche::pluck('name', 'id'));
        $this->refreshCacheEmployee("system.employee.paginated.keys");
    }
    private function refreshCacheEmployee(?string $key): void
    {
        foreach (Cache::get($key, []) as $k) {
            Cache::forget($k);
        }
        Cache::forget($key);
    }
}
