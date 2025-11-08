<div class="modal fade rtl" id="deleteSubscriberModal" tabindex="-1" aria-labelledby="deleteSubscriberModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger" id="deleteSubscriberModalLabel">
                    {{ __('subscribers/subscriber.DELETE_SUBSCRIBER') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <h4 class="fw-bold mb-3">{{ __('subscribers/subscriber.DELETE_SUBSCRIBER_CONFIRM') }} {{ $subscriber->name }}</h4>
                <i class="fa fa-exclamation-triangle text-warning fa-2x mb-3" aria-hidden="true"></i> <!-- أيقونة Font Awesome -->
                <form id="FormDeleteSubscriberModel" data-csrf="{{ csrf_token() }}" action="{{ route('subscriber.delete',$subscriber->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex justify-content-center gap-3 mt-3">
                        <button id="deleteSubscriberModalButton" type="submit" class="btn btn-danger px-4">
                            {{ __('subscribers/subscriber.DELETE') }}
                        </button>
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                            {{ __('subscribers/subscriber.CANCEL') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script src="{{ asset('js/Subscriber/deleteSubscriber.js') }}"></script>