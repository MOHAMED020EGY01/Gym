<div class="table-responsive p-2 d-none d-lg-block rtl">
    <table id="tablePrint" class="table align-middle mb-0">
        <thead>
            <tr>
                <th>{{ __('tableEmployee/employee.IMAGE') }}</th>
                <th>{{ __('tableEmployee/employee.NAME') }}</th>
                <th>{{ __('tableEmployee/employee.PHONE') }}</th>
                <th>{{ __('tableEmployee/employee.STATUS') }}</th>
                <th>{{ __('tableEmployee/employee.TYPE_SALARY') }}</th>
                <th>{{ __('tableEmployee/employee.BRANCHES') }}</th>
                <th>{{ __('tableEmployee/employee.Amount_due') }}</th>
                <th>Last Active</th>
                <th>{{ __('tableEmployee/employee.OPERATIONS') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td>
                        <img src="{{ $employee->default_image }}" alt="Employee Image" width="50" height="50"
                            class="rounded-circle object-fit-cover">
                    </td>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->phone }}</td>
                    <td>
                        @if($employee->status == 'active')
                            <span class="badge bg-success">{{ __('tableEmployee/employee.ACTIVE') }}</span>
                        @else
                            <span class="badge bg-danger">{{ __('tableEmployee/employee.INACTIVE') }}</span>
                        @endif
                    </td>
                    <td>
                        {{ $employee->type_salary }}
                    </td>
                    <td>
                        {{ $employee?->branche?->name ?? 'No Branch' }}
                    </td>
                    <td>
                        {{ $employee->amount_due }}
                    </td>
                    <td>
                        {{ $employee->lastActive?->diffForHumans() }}
                    </td>
                    <td>
                        <button class="edit-form-Employee" type="button" modal="true" data-id="{{ $employee->id }}"
                            style="outline: none; background: transparent; border: none;">
                            <i class="fas fa-edit text-primary"></i>
                        </button>

                        <button class="delete-form-Employee" type="button" modal="true" data-id="{{ $employee->id }}"
                            style="outline: none; background: transparent; border: none;">
                            <i class="fas fa-trash-alt text-danger"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">{{ __('tableEmployee/employee.NO_DATA_AVAILABLE') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>