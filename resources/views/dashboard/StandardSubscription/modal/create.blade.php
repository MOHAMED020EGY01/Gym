<div class="modal fade" id="createStandardSubscriptionModal" tabindex="-1"
    aria-labelledby="createStandardSubscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title" id="createStandardSubscriptionModalLabel">
                    <i class="fas fa-plus me-2"></i>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('standardSubscription.store') }}" method="POST">
                @csrf
                <div class="modal-body rtl">
                    <div class="container">
                        <div class="row">
                            <div class=" col-12">
                                <div class="mb-3">
                                    <label for="standardSubscriptionName"
                                        class="form-label">{{ __('standard/standard.ADD_NEW_STANDARD_SUBSCRIPTION') }}</label>
                                    <input type="text" class="form-control" id="standardSubscriptionName"
                                        name="name">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="standardSubscriptionPrice"
                                        class="form-label">{{ __('standard/standard.PRICE') }}</label>
                                    <input type="text" class="form-control" id="standardSubscriptionPrice"
                                        name="price">
                                </div>
                            </div>

                            <div class="col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="standardSubscriptionLessons"
                                        class="form-label">{{ __('standard/standard.LESSONS') }}</label>
                                    <input type="text" class="form-control" id="standardSubscriptionLessons"
                                        name="lessons">
                                </div>
                            </div>


                            <div class="col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="standardSubscriptionDuration_unit"
                                        class="form-label">{{ __('standard/standard.DURATION_UNIT') }}</label>
                                    <select class="form-control" id="standardSubscriptionDuration_unit"
                                        name="duration_unit" onchange="updateDurationValues()">
                                        <option value="day" selected>{{ __('standard/standard.DAYS') }}</option>
                                        <option value="week">{{ __('standard/standard.WEEKS') }}</option>
                                        <option value="month">{{ __('standard/standard.MONTHS') }}</option>
                                        <option value="year">{{ __('standard/standard.YEARS') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="standardSubscriptionDuration"
                                        class="form-label">{{ __('standard/standard.DURATION_VALUE') }}</label>
                                    <select class="form-control" id="standardSubscriptionDuration" name="duration">
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">{{ __('standard/standard.CANCEL') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('standard/standard.CREATE') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
