<?php

namespace App\Repositories;

use App\Models\Branche;
use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use RuntimeException;
use Throwable;

class EmployeeRepository
{
    const CACHE_COUNT = 'system.employee.count';
    const CACHE_COUNT_TRASHED = 'system.employee.count.trashed';
    const CACHE_PAGINATED_KEYS = 'system.employee.paginated.keys';
    const CACHE_BRANCH_LIST = 'system.branches.list';
    public function getPaginatedFiltered(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $key = 'system.employee.paginated.' . md5(json_encode([
            'filters' => $filters,
            'perPage' => $perPage,
            'page' => request('page', 1),
        ]));

        $this->cacheStore($key, self::CACHE_PAGINATED_KEYS);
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
        $key = 'system.employee.paginated.' . md5(json_encode([
            'filters' => $filters,
            'perPage' => $perPage,
            'page' => request('page', 1),
        ]));

        $this->cacheStore($key, self::CACHE_PAGINATED_KEYS);

        return Cache::rememberForever(
            $key,
            fn() => Employee::onlyTrashed()
                ->with(['branche'])
                ->filter($filters)
                ->orderBy('created_at', 'desc')
                ->paginate($perPage)
        );
    }

    public function getTrashedEmployees(): Collection
    {
        return Employee::onlyTrashed()->get();
    }

    public function findTrashedById(int $id): ?Employee
    {
        try {
            return Employee::onlyTrashed()->find($id);

        } catch (Throwable $e) {
            report($e);
            throw new RuntimeException("Employee not found");
        }
    }

    public function create(array $data): Employee
    {
        try {
            return Employee::create($data);
        } catch (Throwable $e) {
            report($e);
            throw new RuntimeException("Failed to create employee");
        }
    }

    public function update(Employee $employee, array $data): void
    {
        try {
            $employee->fill($data);
            if ($employee->isDirty()) {
                $employee->save();
            }
        } catch (Throwable $e) {
            report($e);
            throw new RuntimeException("Failed to update employee");
        }
    }

    public function delete(Employee $employee)
    {
        try {
            $employee->delete();
        } catch (Throwable $e) {
            report($e);
            throw new RuntimeException("Failed to delete employee");
        }
    }


    public function forceDelete(Employee $employee)
    {
        try {
            $employee->forceDelete();
        } catch (Throwable $e) {
            report($e);
            throw new RuntimeException("Failed to force delete employee");
        }
    }
    public function restore(Employee $employee)
    {
        try {
            $employee->restore();
            return true;
        } catch (Throwable $e) {
            report($e);
            throw new RuntimeException("Failed to restore employee");
        }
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




    //************************** Helper Functions ************************** */
    private function cacheHelper(string  $key, callable  $callback)
    {
        $result = cache()->rememberForever(
            $key,
            $callback
        );
        return $result;
    }
    private function cacheStore($key, $nameKey)
    {
        $keys = Cache::get($nameKey, []);
        if (!in_array($key, $keys)) {
            $keys[] = $key;
            Cache::forever($nameKey, $keys);
        }
    }
}
