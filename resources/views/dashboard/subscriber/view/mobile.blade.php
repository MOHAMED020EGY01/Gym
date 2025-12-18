<div @class(['d-md-none', 'p-2', 'bg-body-secondary', 'text-body', 'rounded-3', 'shadow-sm'])>
    @if($subscribers->count() > 0)
        @foreach ($subscribers as $subscriber)
            <div @class(['card', 'mb-3', 'shadow-sm']) style="border-radius: 15px;">
                <div @class(['card-body'])>
                    <p><strong>{{ __('subscribers/subscriber.CODE') }}:</strong> {{ $subscriber->code }}</p>
                    <p><strong>{{ __('subscribers/subscriber.NAME') }}:</strong> {{ $subscriber->name }}</p>
                    <p><strong>{{ __('subscribers/subscriber.PHONE') }}:</strong> {{ $subscriber->phone }}</p>
                    <p><strong>{{ __('subscribers/subscriber.GENDER') }}:</strong> {{ $subscriber->Gender }}</p>
                    <div @class(['d-flex', 'justify-content-end'])>
                        <a href="{{route('allPlan', [$subscriber->id])}}"
                            title="{{ __('subscribers/subscriber.PLAN_SUBSCRIBER') }}">
                            <i @class(['fas', 'fa-calendar-check', 'text-primary', 'fs-5', 'me-3'])></i>
                        </a>
                        <button @class(['edit-form-Subscriber']) type="button" modal="true" data-id="{{ $subscriber->id }}"
                            style="outline: none; background: transparent; border: none;">
                            <i @class(['fas', 'fa-edit', 'text-primary'])></i>
                        </button>

                        <button @class(['delete-form-Subscriber']) type="button" modal="true" data-id="{{ $subscriber->id }}"
                            style="outline: none; background: transparent; border: none;">
                            <i @class(['fas', 'fa-trash-alt', 'text-danger', 'fs-5'])></i>
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div @class(['text-center'])>{{ __('subscribers/subscriber.NO_DATA_AVAILABLE') }}</div>
    @endif
</div>