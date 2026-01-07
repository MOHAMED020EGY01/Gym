<div class="modal fade rtl" id="createEmployeeModal" tabindex="-1" aria-labelledby="createEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title" id="createEmployeeModalLabel">
                    <i class="fas fa-user-plus me-2"></i> {{ __('tableEmployee/employee.ADD_NEW_EMPLOYEE') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="FormEmployeeModel" data-csrf="{{ csrf_token() }}" action="{{ route('employee.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <!-- الاسم -->
                        <div class="col-md-6">
                            <label for="name" class="form-label">
                                <i class="fas fa-user me-1"></i> {{ __('tableEmployee/employee.NAME') }}
                            </label>
                            <x-foromAjax.input
                                id="name"
                                name="name"
                                placeholder="{{ __('tableEmployee/employee.NAME') }}"
                                type="text"
                                required
                                minlength="3"
                                maxlength="100"
                                pattern="^[A-Za-z\s]{3,100}$"
                                class="form-control" />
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
                                placeholder="{{ __('tableEmployee/employee.PHONE') }}"
                                type="text"
                                required
                                autocomplete="off"
                                minlength="11"
                                maxlength="11"
                                pattern="^(010|011|012|015)[0-9]{8}$"
                                class="form-control" />
                            <span id="error-phone" class="invalid-feedback"></span>
                        </div>

                        <!-- كلمة المرور -->
                        <div class="col-md-6">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-1"></i> {{ __('tableEmployee/employee.PASSWORD') }}
                            </label>
                            <div class="input-group">
                                <x-foromAjax.input
                                    id="password"
                                    name="password"
                                    type="password"
                                    placeholder="{{ __('tableEmployee/employee.PASSWORD') }}"
                                    required
                                    autocomplete="new-password"
                                    class="form-control" />
                                <button type="button" class="btn btn-outline-secondary password-toggle" for="password">
                                    <i class="fas fa-eye-slash"></i>
                                </button>
                                <span id="error-password" class="invalid-feedback"></span>
                            </div>
                        </div>

                        <!-- تأكيد كلمة المرور -->
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">
                                <i class="fas fa-lock me-1"></i> {{ __('tableEmployee/employee.CONFIRM_PASSWORD') }}
                            </label>
                            <div class="input-group">
                                <x-foromAjax.input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    placeholder="{{ __('tableEmployee/employee.CONFIRM_PASSWORD') }}"
                                    required
                                    autocomplete="new-password"
                                    class="form-control" />
                                <button type="button" class="btn btn-outline-secondary password-toggle" for="password_confirmation">
                                    <i class="fas fa-eye-slash"></i>
                                </button>
                                <span id="error-password_confirmation" class="invalid-feedback"></span>
                            </div>
                        </div>

                        <!-- الفرع -->
                        <div class="col-md-6">
                            <label for="branche_id" class="form-label">
                                <i class="fas fa-building me-1"></i> {{ __('tableEmployee/employee.BRANCH') }}
                            </label>
                            <x-foromAjax.select id="branche_id" name="branche_id" :options="$branches" default="true" placeholder="No branches?" class="form-select" required />
                            <span id="error-branche_id" class="invalid-feedback"></span>
                        </div>

                        <!-- نوع الراتب -->
                        <div class="col-md-6">
                            <label for="type_salary" class="form-label">
                                <i class="fas fa-money-bill-wave me-1"></i> {{ __('tableEmployee/employee.TYPE_SALARY') }}
                            </label>
                            <x-foromAjax.select id="type_salary" name="type_salary" :options="$typeSalaries" class="form-select" required />
                            <span id="error-type_salary" class="invalid-feedback"></span>
                        </div>

                        <!-- المبلغ -->
                        <div class="col-md-6">
                            <label for="amount_due" class="form-label">
                                <i class="fas fa-coins me-1"></i> {{ __('tableEmployee/employee.Amount_due') }}
                            </label>
                            <x-foromAjax.input
                                id="amount_due"
                                name="amount_due"
                                type="text"
                                class="form-control"
                                placeholder="{{ __('tableEmployee/employee.Amount_due') }}"
                                required />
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
                                accept="image/*" />
                            <span id="error-image" class="invalid-feedback"></span>
                        </div>
                    </div>

                    <!-- أزرار الإرسال -->
                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-plus me-1"></i> {{ __('tableEmployee/employee.ADD') }}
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

<script src="{{ asset('js/Employee/createEmployee.js') }}"></script>