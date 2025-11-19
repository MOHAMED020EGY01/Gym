@props([
    'Total'=>0,
    'TotalPage'=>0,
    'filter'=>false,
    'print'=>false,
    'add'=>false,
    'Modal_id'=>"",
    'id'=>"",
    'title'=>"",
])

<div class="mb-4 shadow-sm rounded-3 px-4 py-2 d-flex justify-content-between flex-wrap gap-2 align-items-center w-100">
    {{-- left   Add & Print --}}
    <div class="d-flex gap-2 flex-wrap">
        @if($add == true)
        <button id="{{ $id }}" type="button" modal="true" {{ $attributes }} class="btn btn-primary d-flex align-items-center">
            <i class="fas fa-user-plus me-2"></i> {{ $title }}
        </button>
        @endif

        @if($print == true)
        <button type="button" class="btn btn-info d-flex align-items-center" onclick="printTable()">
            <i class="fas fa-print me-2"></i> {{ __('serchTool/serchTool.PRINT') }}
        </button>
        @endif
    </div>

    {{-- Right  Filter and Total Member and Total Page --}}
    <div class="d-flex gap-2 flex-wrap">
        @if($filter == true)
            <button id="filter" class="btn btn-secondary d-flex align-items-center" type="button">
                <i class="fas fa-filter me-2"></i> {{ __('serchTool/serchTool.FILTER') }}
            </button>
        @endif

        @if($Total > 0)
            {{-- Total Member --}}
            <span title="{{ __('serchTool/serchTool.TOTAL_MEMBER_IN_GYM') }}" class="btn btn-primary text-white d-flex align-items-center py-2 px-3">
                <i class="fas fa-users me-2"></i> {{ $Total }}
            </span>
        @endif

        @if($TotalPage > 0)
            {{-- Total Page --}}
            <span title="{{ __('serchTool/serchTool.TOTAL_IN_PAGE') }}" class="btn btn-primary text-white d-flex align-items-center py-2 px-3">
                <i class="fas fa-user me-2"></i> {{ $TotalPage }}
            </span>
        @endif
        
    </div>
</div>