<table id="tablePrint" @class(['d-none', 'd-md-table', 'table', 'align-items-center', 'mb-0'])>
    <thead>
        <tr>
            <th>{{ __('subscribers/subscriber.CODE') }}</th>
            <th>{{ __('subscribers/subscriber.NAME') }}</th>
            <th>{{ __('subscribers/subscriber.PHONE') }}</th>
            <th>{{ __('subscribers/subscriber.OPERATIONS') }}</th>
        </tr>
    </thead>
    <tbody>
        @if($subscribers->count() > 0)
            @foreach ($subscribers as $subscriber)
                <tr>
                    <td>{{ $subscriber->code }}</td>
                    <td>
                        @if(strtolower($subscriber->Gender) === 'male')
                            <i @class(['fas', 'fa-male', 'text-primary']) title="{{ __('subscribers/subscriber.MALE') }}"></i>
                        @elseif(strtolower($subscriber->Gender) === 'female')
                            <i @class(['fas', 'fa-female', 'text-danger']) title="{{ __('subscribers/subscriber.FEMALE') }}"></i>
                        @endif
                        {{ $subscriber->name }}

                    </td>
                    <td>{{ $subscriber->phone }}</td>
                    <td>
                        <a href="{{route('allPlan', [$subscriber->id])}}"
                            title="{{ __('subscribers/subscriber.PLAN_SUBSCRIBER') }}">
                            <i @class(['fas', 'fa-calendar-check', 'text-primary', 'me-2'])></i>
                        </a>
                        <button @class(['edit-form-Subscriber']) type="button" modal="true" data-id="{{ $subscriber->id }}"
                            style="outline: none; background: transparent; border: none;">
                            <i @class(['fas', 'fa-edit', 'text-primary'])></i>
                        </button>

                        <button @class(['delete-form-Subscriber']) type="button" modal="true" data-id="{{ $subscriber->id }}"
                            style="outline: none; background: transparent; border: none;">
                            <i @class(['fas', 'fa-trash-alt', 'text-danger'])></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="6" @class(['text-center', 'py-4', 'text-muted'])>
                    <i class="fa-solid fa-info-circle me-1"></i> {{ __('subscribers/subscriber.NO_DATA_AVAILABLE') }}
                </td>
            </tr>
        @endif
    </tbody>
</table>