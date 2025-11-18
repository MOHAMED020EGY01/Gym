<!-- ========================================= Modal Add Standard Subscription ========================================= -->
<div class="modal fade rtl" id="addStandardSubscriptionModal" tabindex="-1"
    aria-labelledby="addStandardSubscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title" id="addStandardSubscriptionModalLabel">
                    {{ __('allPlan/allPlan.ADD_NEW_STANDARD_SUBSCRIPTION') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('addStandardSubscription') }}" method="POST" class="rtl p-3">
                @csrf

                <!-- Subscription Plan -->
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="standardSubscriptionDuration" class="form-label fw-semibold">
                                    {{ __('allPlan/allPlan.SELECT_SUBSCRIPTION_PLAN') }}
                                </label>
                                <select class="form-control form-select" id="standardSubscriptionDuration"
                                    name="standardSubscription_id" required>
                                    <option disabled value="" selected>
                                        {{ __('allPlan/allPlan.SELECT_SUBSCRIPTION_PLAN') }}
                                    </option>
                                    @foreach ($standardSubscriptions as $standardSubscription)

                                        <option value="{{ $standardSubscription->id }}"
                                            data-duration_unit="{{ $standardSubscription->duration_unit }}"
                                            data-duration="{{ $standardSubscription->duration }}"
                                            data-price="{{ $standardSubscription->price }}">

                                            {{ $standardSubscription->name }} | {{ $standardSubscription->duration_unit }} -
                                            {{ $standardSubscription->duration }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <!-- Start Date -->
                            <div class="mb-3">
                                <label for="startDate"
                                    class="form-label fw-semibold">{{ __('allPlan/allPlan.START_DATE') }}</label>
                                <input type="date" class="form-control" id="startDate"
                                    value="{{ now()->format('Y-m-d') }}" name="start_date" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <!-- End Date -->
                            <div class="mb-3">
                                <label for="endDate"
                                    class="form-label fw-semibold">{{ __('allPlan/allPlan.END_DATE') }}</label>
                                <input type="text" class="form-control" id="endDate" name="end_date" value="" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!-- Price -->
                            <div class="mb-3">
                                <label for="price"
                                    class="form-label fw-semibold">{{ __('allPlan/allPlan.PRICE') }}</label>
                                <p type="text" class="form-control" id="price" name="price">0</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!-- Paid -->
                            <div class="mb-3">
                                <label for="paid"
                                    class="form-label fw-semibold">{{ __('allPlan/allPlan.PAID') }}</label>
                                <input type="text" class="form-control" id="paid" name="paid">
                            </div>
                        </div>
                        <input type="hidden" name="subscriber_id" value="{{ $subscriber->id }}">
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                        {{ __('allPlan/allPlan.CANCEL') }}
                    </button>
                    <button type="submit" class="btn btn-primary px-4">
                        {{ __('allPlan/allPlan.CREATE') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    document.addEventListener("show.bs.modal",function () {
        //* Get End Date Input
        const startDate = document.getElementById('startDate');
        const endDateInput = document.getElementById('endDate');
        const standardSubscriptionDuration = document.getElementById('standardSubscriptionDuration');

        standardSubscriptionDuration.addEventListener('change', updateEndDate)
        startDate.addEventListener('change', updateEndDate)

        function updateEndDate() {
            const durationUnit = standardSubscriptionDuration.options[standardSubscriptionDuration.selectedIndex].getAttribute('data-duration_unit');
            const duration = Number(standardSubscriptionDuration.options[standardSubscriptionDuration.selectedIndex].getAttribute('data-duration'));
            const endDate = new Date(startDate.value);

            switch (durationUnit) {
                case 'day':
                    endDate.setDate(endDate.getDate() + duration);
                    break;
                case 'week':
                    endDate.setDate(endDate.getDate() + duration * 7);
                    break;
                case 'month':
                    endDate.setMonth(endDate.getMonth() + duration);
                    break;
                case 'year':
                    endDate.setFullYear(endDate.getFullYear() + duration);
                    break;
            }

            endDateInput.value = endDate.toISOString().split('T')[0];
        }

        //* Get Price
        const priceP = document.getElementById('price');
        const standardSubscriptionPrice = document.getElementById('standardSubscriptionDuration');
        standardSubscriptionPrice.addEventListener('change', updatePrice)

        function updatePrice() {
            const price = standardSubscriptionPrice.options[standardSubscriptionPrice.selectedIndex].getAttribute('data-price');
            priceP.textContent = price;
        }
    });
</script>