                    <div class="d-md-none p-2 bg-body-secondary text-body rounded-3 shadow-sm rtl">
                        @forelse ($StandardSubscriptions as $StandardSubscription)
                        <div class="card mb-3 shadow-sm rounded-3 rtl">
                            <div class="card-body">
                                <p><strong>{{ __('standard/standard.NAME') }}:</strong> {{ $StandardSubscription->name }}</p>
                                <p><strong>{{ __('standard/standard.LESSONS') }}:</strong> {{ $StandardSubscription->lessons }}</p>
                                <p><strong>{{ __('standard/standard.PRICE') }}:</strong> {{ $StandardSubscription->price }}</p>
                                <p><strong>{{ __('standard/standard.DURATION') }}:</strong> {{ $StandardSubscription->duration }} {{ $StandardSubscription->duration_unit }}</p>
                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editStandardSubscriptionModal"
                                    data-id="{{ $StandardSubscription->id }}"
                                    title="{{ __('subscribers/subscriber.EDIT_SUBSCRIBER') }}">
                                    <i class="fas fa-edit text-success"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteStandardSubscriptionModal"
                                    data-id="{{ $StandardSubscription->id }}"
                                    title="{{ __('subscribers/subscriber.DELETE_SUBSCRIBER') }}">
                                    <i class="fas fa-trash-alt text-danger"></i>
                                </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center">{{ __('standard/standard.NO_DATA_AVAILABLE') }}</div>
                        @endforelse
                    </div>