<div class="modal fade rtl" id="createSubscriberModal" tabindex="-1" aria-labelledby="createSubscriberModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title" id="createSubscriberModalLabel">
                    <i class="fas fa-user-plus me-2"></i> {{ __('subscribers/subscriber.ADD_NEW_SUBSCRIBER') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="FormSubscriberModel" data-csrf="{{ csrf_token() }}" action="{{ route('subscriber.store',$branche) }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <!-- الاسم -->
                        <div class="col-md-6">
                            <label for="name" class="form-label">
                                <i class="fas fa-user me-1"></i> {{ __('subscribers/subscriber.SUBSCRIBER_NAME') }}
                            </label>
                            <x-foromAjax.input
                                id="name"
                                name="name"
                                placeholder="{{ __('tableEmployee/employee.NAME') }}"
                                type="text"
                                required
                                minlength="3"
                                maxlength="100"
                                pattern="^[A-Za-z\u0600-\u06FF\s]{3,100}$"
                                class="form-control" />
                            <span id="error-name" class="invalid-feedback"></span>
                        </div>

                        <!-- الهاتف -->
                        <div class="col-md-6">
                            <label for="phone" class="form-label">
                                <i class="fas fa-phone me-1"></i> {{ __('subscribers/subscriber.PHONE_NUMBER') }}
                            </label>
                            <x-foromAjax.input
                                id="phone"
                                name="phone"
                                placeholder="{{ __('subscribers/subscriber.PHONE_NUMBER') }}"
                                type="text"
                                required
                                autocomplete="off"
                                minlength="11"
                                maxlength="11"
                                pattern="^(010|011|012|015)[0-9]{8}$"
                                class="form-control" />
                            <span id="error-phone" class="invalid-feedback"></span>
                        </div>

                        <!-- النوع -->
                        <div class="col-md-6">
                            <label for="Gender" class="form-label">
                                <i class="fas fa-building me-1"></i> {{ __('subscribers/subscriber.GENDER') }}
                            </label>
                            <x-foromAjax.select id="Gender" name="Gender" :options="$gender" class="form-select" required />
                            <span id="error-Gender" class="invalid-feedback"></span>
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

<script src="{{ asset('js/Subscriber/createSubscriber.js') }}"></script>
