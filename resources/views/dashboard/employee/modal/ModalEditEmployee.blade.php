<div class="modal fade rtl" id="editEmployeeModal" tabindex="-1" aria-labelledby="editEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title" id="editEmployeeModalLabel">
                    <i class="fas fa-user-edit me-2"></i> {{ __('tableEmployee/employee.EDIT_EMPLOYEE') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="FormEmployeeModelEdit" data-csrf="{{ csrf_token() }}" action="{{ route('employee.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                    <div class="row g-3">
                        <!-- الاسم -->
                        <div class="col-md-6">
                            <label for="name" class="form-label">
                                <i class="fas fa-user me-1"></i> {{ __('tableEmployee/employee.NAME') }}
                            </label>
                            <x-foromAjax.input
                                id="name"
                                name="name"
                                value="{{ $employee->name }}"
                                type="text"
                                class="form-control"
                                placeholder="{{ __('tableEmployee/employee.NAME') }}"
                                required/>
                            <span id="error-name" class="invalid-feedback"></span>
                        </div>

                        <!-- الهاتف -->
                        <div class="col-md-6">
                            <label for="phone" class="form-label">
                                <i class="fas fa-phone me-1"></i> {{ __('tableEmployee/employee.PHONE') }}
                            </label>
                            <x-foromAjax.input
                                id="phone"
                                name="phone"
                                value="{{ $employee->phone }}"
                                type="text"
                                class="form-control"
                                placeholder="{{ __('tableEmployee/employee.PHONE') }}"
                                required/>
                            <span id="error-phone" class="invalid-feedback"></span>
                        </div>

                        <!-- الفرع -->
                        <div class="col-md-6">
                            <label for="branche_id" class="form-label">
                                <i class="fas fa-building me-1"></i> {{ __('tableEmployee/employee.BRANCH') }}
                            </label>
                            <x-foromAjax.select
                                id="branche_id"
                                name="branche_id"
                                :options="$branches"
                                class="form-select"
                                value="{{ $employee->branche_id }}"
                                default="true"
                                placeholder="No BRANCH?"
                                required/>
                            <span id="error-branche_id" class="invalid-feedback"></span>
                        </div>

                        <!-- نوع الراتب -->
                        <div class="col-md-6">
                            <label for="type_salary" class="form-label">
                                <i class="fas fa-money-bill-wave me-1"></i> {{ __('tableEmployee/employee.TYPE_SALARY') }}
                            </label>
                            <x-foromAjax.select
                                id="type_salary"
                                name="type_salary"
                                :options="$typeSalaries"
                                class="form-select"
                                value="{{ $employee->type_salary }}"
                                required/>
                            <span id="error-type_salary" class="invalid-feedback"></span>
                        </div>

                        <!-- Role  -->
                        <div class="col-md-6">
                            <label for="role_id" class="form-label">
                                <i class="fas fa-user-shield me-1"></i>
                            </label>
                            <x-foromAjax.select
                                id="role_id"
                                name="role_id"
                                :options="$roles"
                                class="form-select"
                                value="{{ $employee->role_id }}"
                                default="true"
                                placeholder="No ROLE?"
                                required/>
                            <span id="error-status" class="invalid-feedback"></span>
                        </div>

                        <!-- حاله  -->
                        <div class="col-md-6">
                            <label for="status" class="form-label">
                                <i class="fas fa-money-bill-wave me-1"></i>
                            </label>
                            <x-foromAjax.select
                                id="status"
                                name="status"
                                :options="$status"
                                class="form-select"
                                value="{{ $employee->status }}"
                                required/>
                            <span id="error-status" class="invalid-feedback"></span>
                        </div>

                        <!-- المبلغ المستحق -->
                        <div class="col-md-6">
                            <label for="amount_due" class="form-label">
                                <i class="fas fa-coins me-1"></i> {{ __('tableEmployee/employee.Amount_due') }}
                            </label>
                            <x-foromAjax.input
                                id="amount_due"
                                name="amount_due"
                                value="{{ $employee->amount_due }}"
                                type="text"
                                class="form-control"
                                placeholder="{{ __('tableEmployee/employee.Amount_due') }}"
                                required/>
                            <span id="error-amount_due" class="invalid-feedback"></span>
                        </div>

                        <!-- الصورة -->
                        <div class="col-md-6">
                            <label for="image" class="form-label">
                                <i class="fas fa-image me-1"></i> {{ __('tableEmployee/employee.IMAGE') }}
                            </label>
                            <x-foromAjax.input
                                id="image"
                                name="image"
                                type="file"
                                class="form-control"
                                accept="image/*"/>
                            <span id="error-image" class="invalid-feedback"></span>
                        </div>
                    </div>

                    <!-- أزرار الإرسال -->
                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i> {{ __('tableEmployee/employee.SAVE') }}
                        </button>
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> {{ __('tableEmployee/employee.CLOSE') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/Employee/editEmployee.js') }}"></script>
