<table id="tablePrint" @class([
    'd-none',
    'd-md-table',
    'table',
    'align-items-center',
    'mb-0',
])>
    <thead>
        <tr>
            <th>name</th>
            <th>address</th>
            <th>phone</th>
            <th>created at</th>
            <th>Operaction</th>
        </tr>
    </thead>
    <tbody>
        @if ($branches->count() > 0)
            @foreach ($branches as $branch)
                <tr>
                    <td>{{ $branch->name ?? 'N/A' }}</td>
                    <td>{{ $branch->address ?? 'N/A' }}</td>
                    <td>{{ $branch->phone ?? 'N/A' }}</td>
                    <td>{{ $branch->created_at ?? 'N/A' }}</td>
                    <td>
                        <button type="button" class="btn text-info restored-form-Branche"
                            data-id="{{ $branch->id }}">
                            <i class="fa-solid fa-trash-arrow-up"></i>
                        </button>
                        <button type="button" class="btn text-danger force-delete-form-Branche"
                            data-id="{{ $branch->id }}">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="5" @class(['text-center', 'py-4', 'text-muted'])>
                    <i class="fa-solid fa-info-circle me-1"></i> No data available
                </td>
            </tr>
        @endif
    </tbody>
</table>
