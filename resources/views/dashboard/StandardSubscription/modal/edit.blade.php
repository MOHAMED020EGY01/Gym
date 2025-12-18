<div class="modal fade" id="editStandardSubscriptionModal" tabindex="-1"
    aria-labelledby="editStandardSubscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title" id="editStandardSubscriptionModalLabel">
                    <i class="fas fa-edit me-2"></i>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editStandardSubscriptionForm"
                action="{{ route('standardSubscription.update', $StandardSubscription->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-content">
                    <div class="container">
                        <div class="row">

                            <div class="col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="edit-name" class="form-label">{{ __('standard/standard.NAME') }}</label>
                                    <input type="text" class="form-control" id="edit-name" name="name" required>
                                </div>
                            </div>

                            <div class="col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="edit-lessons"
                                        class="form-label">{{ __('standard/standard.LESSONS') }}</label>
                                    <input type="number" class="form-control" id="edit-lessons" name="lessons" required>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="edit-duration"
                                        class="form-label">{{ __('standard/standard.DURATION_VALUE') }}</label>
                                    <input type="number" class="form-control" id="edit-duration" name="duration"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="edit-duration-unit"
                                        class="form-label">{{ __('standard/standard.DURATION_UNIT') }}</label>
                                    <select class="form-control" id="edit-duration-unit" name="duration_unit" required>
                                        <option value="day">{{ __('standard/standard.DAYS') }}</option>
                                        <option value="week">{{ __('standard/standard.WEEKS') }}</option>
                                        <option value="month">{{ __('standard/standard.MONTHS') }}</option>
                                        <option value="year">{{ __('standard/standard.YEARS') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="edit-price"
                                        class="form-label">{{ __('standard/standard.PRICE') }}</label>
                                    <input type="text" class="form-control" id="edit-price" name="price" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">{{ __('standard/standard.CANCEL') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('standard/standard.UPDATE') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>