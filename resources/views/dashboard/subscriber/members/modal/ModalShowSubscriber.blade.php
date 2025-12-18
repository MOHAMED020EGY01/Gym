<div class="modal fade rtl" id="showSubscriberModal" tabindex="-1" aria-labelledby="showSubscriberModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title" id="showSubscriberModalLabel">
                    <i class="fas fa-eye me-2"></i> Show Details <span id="nameShow"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div id="showSubscriberModalBody" class="modal-body p-4">
                <div style="height: 200px; overflow-y: auto;">
                    <p><strong>{{ __('members/member.PHONE') }} : </strong> <span id="phoneShow"></span></p>
                    <p><strong>{{ __('members/member.BRANCH') }} : </strong> <span id="brancheShow"></span></p>
                    <div class="card-header bg-primary text-white d-flex align-items-center p-1 rounded-2">
                        <i class="bi bi-cash-coin fs-5 me-2"></i>
                        <h5 class="mb-0">Attendance Records</h5>
                    </div>
                    <table id="tableShowDetailsMemberAttendanceRecords" class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th>date_time</th>
                                <th>branche Record</th>
                                <th>standard Record</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>