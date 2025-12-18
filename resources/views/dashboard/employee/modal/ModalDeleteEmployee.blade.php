<div class="modal fade rtl" id="deleteEmployeeModal" tabindex="-1" aria-labelledby="deleteEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger" id="deleteEmployeeModalLabel">
                    {{ __('tableEmployee/employee.DELETE_EMPLOYEE') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <h4 class="fw-bold mb-3">{{ __('tableEmployee/employee.DELETE_EMPLOYEE_CONFIRM') }}</h4>
                <i class="fa fa-exclamation-triangle text-warning fa-2x mb-3" aria-hidden="true"></i> <!-- أيقونة Font Awesome -->
                <form id="FormDeleteEmployeeModel" data-csrf="{{ csrf_token() }}" action="{{ route('employee.destroy',$id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex justify-content-center gap-3 mt-3">
                        <button id="deleteEmployeeModalButton" type="submit" class="btn btn-danger px-4">
                            {{ __('tableEmployee/employee.DELETE') }}
                        </button>
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                            {{ __('tableEmployee/employee.CANCEL') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script src="{{ asset('js/Employee/deleteEmployee.js') }}"></script>