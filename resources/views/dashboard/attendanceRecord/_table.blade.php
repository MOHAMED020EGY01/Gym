<div class="table-responsive p-0 d-none d-md-block">
    <table id="tableAttendanceRecord" class="table align-items-center mb-0">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Phone</th>
                <th>branch</th>
                <th>join in</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                    <td>{{ $record->subscriber->code }}</td>
                    <td>
                        @if (strtolower($record->subscriber->Gender) === 'male')
                            <i class="fas fa-male text-primary" title="{{ __('subscriber.MALE') }}"></i>
                        @elseif(strtolower($record->subscriber->Gender) === 'female')
                            <i class="fas fa-female text-danger" title="{{ __('subscriber.FEMALE') }}"></i>
                        @endif
                        {{ $record->subscriber->name }}

                    </td>
                    <td>{{ $record->subscriber->phone }}</td>
                    <td>{{ $record->branche->name }}</td>
                    <td>{{ $record->date_time }}</td>
                </tr>
            @empty
                <tr class="notFound">
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="fa-solid fa-info-circle me-1"></i>
                        {{ __('subscriber.NO_DATA_AVAILABLE') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
