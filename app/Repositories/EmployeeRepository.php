<?php

namespace App\Repositories;

use App\Models\Branche;
use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class EmployeeRepository
{
    const CACHE_COUNT = 'system.employee.count';
    const CACHE_COUNT_TRASHED = 'system.employee.count.trashed';
    const CACHE_PAGINATED_KEYS = 'system.employee.paginated.keys';
    const CACHE_BRANCH_LIST = 'system.branches.list';
    public function getPaginatedFiltered(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $key = 'system.employee.paginated.' . md5(json_encode($filters));

        $this->cacheStore($key,self::CACHE_PAGINATED_KEYS);
        return Cache::rememberForever(
            $key,
            fn() => Employee::query()
                ->with(['branche'])
                ->filter($filters)
                ->orderBy('created_at', 'desc')
                ->paginate($perPage)
        );

    }
    public function getPaginatedFilteredTrashed(array $filters, int $perPage = 15)
    {
        $key = 'system.employee.paginated.' . md5(json_encode($filters));

        $this->cacheStore($key,self::CACHE_PAGINATED_KEYS);

        return Cache::rememberForever(
            $key,
            fn() => Employee::onlyTrashed()
            ->with(['branche'])
            ->filter($filters)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
        );
    }

    public function create(array $data): Employee
    {
        return Employee::create($data);
    }

    public function update(Employee $employee, array $data): bool
    {
        $employee->fill($data);
        if ($employee->isDirty()) {
            $employee->save();
            return true;
        }
        return false;
    }

    public function delete(Employee $employee): bool
    {
        return $employee->delete();
    }

    public function getTypeSalaries(): array
    {
        return Employee::TYPE_SALARY;
    }
    public function getCount(): int
    {
        return $this->cacheHelper(
            self::CACHE_COUNT,
            fn() => Employee::count()
        );
    }

    public function getCountTrashed()
    {
        return $this->cacheHelper(
            self::CACHE_COUNT_TRASHED,
            fn() => Employee::onlyTrashed()->count()
        );
    }

    public function getBranchList(): Collection
    {
        return $this->cacheHelper(
            self::CACHE_BRANCH_LIST,
            fn() => Branche::pluck('name', 'id')
        );
    }

    /**
     * Summary of getEmployeeTrashed
     * @return Collection|\Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getTrashedEmployees(): Collection
    {
        return Employee::onlyTrashed()->get();
    }

    /**
     * Summary of getEmployeeTrashedById
     * @param int $id
     * @return object|\Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|\Illuminate\Database\Query\Builder
     */
    public function findTrashedById(int $id): ?Employee
    {
        return Employee::onlyTrashed()->find($id);
    }

    public function forceDelete(Employee $employee): bool
    {
        return $employee->forceDelete();
    }
    public function restore(Employee $employee): bool
    {
        return $employee->restore();
    }

    //************************** Helper Functions ************************** */
    private function cacheHelper($key, $callback)
    {
        $result = cache()->rememberForever(
            $key,
            $callback
        );
        return $result;
    }
    private function cacheStore($key,$nameKey)
    {
        $keys = Cache::get($nameKey, []);
        if (!in_array($key, $keys)) {
            $keys[] = $key;
            Cache::forever( $nameKey, $keys);
        }
    }
}
