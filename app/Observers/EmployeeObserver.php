<?php

namespace App\Observers;

use App\Models\Employee;
use Illuminate\Support\Facades\Cache;

class EmployeeObserver
{
    /**
     * Handle the Employee "created" event.
     */
    protected $afterCommit = true;

    public function created(Employee $employee): void
    {
        $this->refreshCache('system.employee.paginated.keys');
        $this->updatedCache(true);
    }

    /**
     * Handle the Employee "updated" event.
     */
    public function updated(Employee $employee): void
    {
        $this->refreshCache('system.employee.paginated.keys');
    }

    /**
     * Handle the Employee "deleted" event.
     */
    public function deleted(Employee $employee): void
    {
        $this->refreshCache('system.employee.paginated.keys');
        $this->updatedCache();
    }
    /**
     * Handle the Employee "restored" event.
     */
    public function restored(Employee $employee): void
    {
        $this->refreshCache('system.employee.paginated.keys');
        $this->updatedCache();
    }

    /**
     * Handle the Employee "force deleted" event.
     */
    public function forceDeleted(Employee $employee): void
    {
        $this->refreshCache('system.employee.paginated.keys');
        $this->updatedCache();
    }


    //*********** Helper Functions *********** */
    private function refreshCache(?string $key): void
    {
        foreach (Cache::get($key, []) as $k) {
            Cache::forget($k);
        }
        Cache::forget($key);
    }
    private function updatedCache(?bool $skipTrashed = false){
        Cache::put('system.employee.count', Employee::count());
        if(!$skipTrashed){
            Cache::put('system.employee.count.trashed', Employee::onlyTrashed()->count());
        }
    }
}
