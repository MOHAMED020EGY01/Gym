<div id="mobileAttendanceRecord" class="d-md-none p-2 bg-body-secondary text-body rounded-3 shadow-sm">
    @forelse ($records as $record)
        <div class="card mb-3 shadow-sm rounded-3">
            <div class="card-body">
                <p><strong>Code:</strong> {{ $record->subscriber->code }}</p>
                <p><strong>Name:</strong> {{ $record->subscriber->name }}</p>
                <p><strong>Phone:</strong> {{ $record->subscriber->phone }}</p>
                <p><strong>branche:</strong>{{ $record->branche->name }}</p>
                <p><strong>Gender:</strong> {{ $record->subscriber->Gender }}</p>
                <p><strong>Join In:</strong> {{ $record->date_time }}</p>
            </div>
        </div>
    @empty
        <div class="text-center notFound">{{ __('subscriber.NO_DATA_AVAILABLE') }}</div>
    @endforelse
</div>
