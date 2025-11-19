<div class="modal fade" id="recordSubscriberModal" tabindex="-1" aria-labelledby="recordSubscriberModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="recordSubscriberModalLabel">{{ __('subscriber.ADD_NEW_SUBSCRIBER') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="subscriberForm" method="POST" action="{{ route('createRecord') }}">
                @csrf
                <div class="modal-body">
                    <!-- Navbar for searching options -->
                    <ul class="nav nav-tabs" id="searchTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="searchByCodeTab" data-bs-toggle="tab" href="#searchByCode"
                                role="tab" aria-controls="searchByCode" aria-selected="true">Search by Code</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="searchByPhoneTab" data-bs-toggle="tab" href="#searchByPhone"
                                role="tab" aria-controls="searchByPhone" aria-selected="false">Search by Phone</a>
                        </li>
                    </ul>

                    <div class="tab-content mt-3" id="searchTabContent">
                        <!-- Search by Code -->
                        <div class="tab-pane fade show active" id="searchByCode" role="tabpanel"
                            aria-labelledby="searchByCodeTab">
                            <div class="mb-3">
                                <label for="searchCode" class="form-label">{{ __('subscriber.CODE') }}</label>
                                <input type="text" class="form-control" id="searchCode" name="search_code">
                                <button type="button"
                                    class="btn btn-info btn-search mt-2" data-url="{{ route('recordSearch') }}">{{ __('subscriber.SEARCH') }}</button>
                            </div>
                        </div>
                        <!-- Search by Phone -->
                        <div class="tab-pane fade" id="searchByPhone" role="tabpanel"
                            aria-labelledby="searchByPhoneTab">
                            <div class="mb-3">
                                <label for="searchPhone" class="form-label">{{ __('subscriber.PHONE_NUMBER') }}</label>
                                <input type="text" class="form-control" id="searchPhone" name="search_phone">
                                <button type="button"
                                    class="btn btn-info btn-search mt-2" data-url="{{ route('recordSearch') }}">{{ __('subscriber.SEARCH') }}</button>
                            </div>
                        </div>
                    </div>

                    <p id="modalMessage"></p>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">{{ __('subscriber.CANCEL') }}</button>
                    <button type="submit" id="createRecordBtn"
                        class="btn btn-primary">{{ __('subscriber.CREATE') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>



