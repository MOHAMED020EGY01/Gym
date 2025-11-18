<div class="modal fade" id="editStandardSubscriptionModal" tabindex="-1"
    aria-labelledby="editStandardSubscriptionModalLabel" aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="editStandardSubscriptionModalLabel">
                    {{ __('allPlan/allPlan.EDIT_STANDARD_SUBSCRIPTION') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('editStandardSubscription', $subscriber->id) }}" method="POST"
                class="rtl">
                @csrf

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="paidE" class="form-label">{{ __('allPlan/allPlan.PAID') }}</label>
                        <input type="text" class="form-control" id="paidE" name="paid" required>
                    </div>


                    <input type="hidden" id="standardSubscriptionId" name="standard_subscription_id" value="{{ $standardSubscription->id }}">
                    <input type="hidden" name="subscriber_id" value="{{ $subscriber->id }}">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">{{ __('allPlan/allPlan.CANCEL') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('allPlan/allPlan.EDIT') }}</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    document.addEventListener("show.bs.modal", function(event) {
        const editModal = document.getElementById('editStandardSubscriptionModal');
        const button = event.relatedTarget;
        const standardSubscriptionId = button.getAttribute('data-id');
        const paidAmount = button.getAttribute('data-paid');

        document.getElementById('standardSubscriptionId').value = standardSubscriptionId;
        document.getElementById('paidE').value = paidAmount;
    });
</script>