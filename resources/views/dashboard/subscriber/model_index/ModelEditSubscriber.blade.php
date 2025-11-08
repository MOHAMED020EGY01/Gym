<div class="modal fade rtl" id="editSubscriberModal" tabindex="-1" aria-labelledby="editSubscriberModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title" id="editSubscriberModalLabel">
                    <i class="fas fa-user-edit me-2"></i> {{ __('subscribers/subscriber.EDIT_SUBSCRIBER') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="FormSubscriberModelEdit" data-csrf="{{ csrf_token() }}"
                    action="{{ route('subscriber.update', $subscriber->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="row g-3">
                        <!-- الاسم -->
                        <div class="col-md-6">
                            <label for="name" class="form-label">
                                <i class="fas fa-user me-1"></i> {{ __('subscribers/subscriber.NAME') }}
                            </label>
                            <x-foromAjax.input id="name" name="name" value="{{ $subscriber->name }}" type="text"
                                class="form-control" placeholder="{{ __('subscribers/subscriber.NAME') }}" required />
                            <span id="error-name" class="invalid-feedback"></span>
                        </div>

                        <!-- الهاتف -->
                        <div class="col-md-6">
                            <label for="phone" class="form-label">
                                <i class="fas fa-phone me-1"></i> {{ __('subscribers/subscriber.PHONE') }}
                            </label>
                            <x-foromAjax.input id="phone" name="phone" value="{{ $subscriber->phone }}" type="text"
                                class="form-control" placeholder="{{ __('subscribers/subscriber.PHONE') }}" required />
                            <span id="error-phone" class="invalid-feedback"></span>
                        </div>

                        <!-- النوع -->
                        <div class="col-md-6">
                            <label for="Gender" class="form-label">
                                <i class="fas fa-building me-1"></i> {{ __('subscribers/subscriber.GENDER') }}
                            </label>
                            <x-foromAjax.select id="Gender" name="Gender" :options="$gender"
                                value="{{ $subscriber->Gender }}" class="form-select" required />
                            <span id="error-Gender" class="invalid-feedback"></span>
                        </div>

                        <!-- أزرار الإرسال -->
                        <div class="d-flex justify-content-center gap-3 mt-4">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i> {{ __('subscribers/subscriber.SAVE') }}
                            </button>
                            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                                <i class="fas fa-times me-1"></i> {{ __('subscribers/subscriber.CLOSE') }}
                            </button>
                        </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/Subscriber/editSubscriber.js') }}"></script>