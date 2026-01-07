<div class="d-lg-none p-2 rtl">
    @forelse ($employees as $employee)
        <div class="card mb-3 shadow-sm rounded-3">
            <div class="card-body">
                <div>
                    <img src="{{ $employee->default_image }}" alt="Employee Image" width="50" height="50"
                        class="rounded-circle object-fit-cover">
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div>
                        <h6 class="mb-0"><strong>{{ __('tableEmployee/employee.NAME') }} :</strong> {{ $employee->name }}
                        </h6>
                        <small><strong>{{ __('tableEmployee/employee.PHONE') }} :</strong> {{ $employee->phone }}</small>
                    </div>
                </div>
                <p><strong>{{ __('tableEmployee/employee.STATUS') }}:</strong>
                    @if($employee->status)
                        <span class="badge bg-success">{{ __('tableEmployee/employee.ACTIVE') }}</span>
                    @else
                        <span class="badge bg-danger">{{ __('tableEmployee/employee.INACTIVE') }}</span>
                    @endif
                </p>
                <p><strong>{{ __('tableEmployee/employee.TYPE_SALARY') }}:</strong> {{ $employee->type_salary }}</p>
                <p><strong>{{ __('tableEmployee/employee.BRANCHES') }}:</strong> {{ $employee?->branche?->name ?? 'No Branch' }}</p>
                <p><strong>{{ __('tableEmployee/employee.Amount_due') }}:</strong> {{ $employee->amount_due }}</p>
                <div class="d-flex justify-content-end">
                    <button class="restored-form-Employee" type="button" modal="true" data-id="{{ $employee->id }}"
                        style="outline: none; background: transparent; border: none;">
                        <i class="fas fa-edit text-primary"></i>
                    </button>

                    <button class="force-delete-form-Employee" type="button" modal="true" data-id="{{ $employee->id }}"
                        style="outline: none; background: transparent; border: none;">
                        <i class="fas fa-trash-alt text-danger"></i>
                    </button>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center">{{ __('tableEmployee/employee.NO_DATA_AVAILABLE') }}</div>
    @endforelse
</div>