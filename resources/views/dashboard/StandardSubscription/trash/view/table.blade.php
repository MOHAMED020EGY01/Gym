<div class="table-responsive p-0 d-none d-md-block">
    <table class="table align-items-center mb-0 rtl">
        <thead>
            <tr>
                <th>{{ __('standard/standard.NAME') }}</th>
                <th>{{ __('standard/standard.LESSONS') }}</th>
                <th>{{ __('standard/standard.PRICE') }}</th>
                <th>{{ __('standard/standard.DURATION') }}</th>
                <th>{{ __('standard/standard.DURATION_UNIT') }}</th>
                <th class="text-end">{{ __('standard/standard.OPERATIONS') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($StandardSubscriptions as $StandardSubscription)
                <tr>
                    <td>{{ $StandardSubscription->name }}</td>
                    <td>{{ $StandardSubscription->lessons }}</td>
                    <td>{{ $StandardSubscription->price }}</td>
                    <td>{{ $StandardSubscription->duration }}</td>
                    <td>{{ $StandardSubscription->duration_unit }}</td>
                    <td class="text-end">
                        <button type="button" class="btn restored-StandardSubscription-modal"
                            data-id="{{ $StandardSubscription->id }}">
                            <i class="fas fa-edit text-warning"></i>
                        </button>
                        <button type="button" class="btn forceDelete-StandardSubscription-modal"
                            data-id="{{ $StandardSubscription->id }}">
                            <i class="fas fa-trash-alt text-danger"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">{{ __('standard/standard.NO_DATA_AVAILABLE') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>