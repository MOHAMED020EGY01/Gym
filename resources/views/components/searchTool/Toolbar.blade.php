@props([
    'filter' => false,
    'print' => false,
    'add' => false,
    'date_time' => false,
    'branch_id' => false,
    'branches' => [],
    'Modal_id' => '',
    'id' => '',
    'title' => '',
])

<div class="mb-4 shadow-sm rounded-3 px-4 py-2 d-flex justify-content-between flex-wrap gap-2 align-items-center w-100">
    {{-- left   Add & Print --}}
    <div class="d-flex gap-2 flex-wrap">
        @if ($add == true)
            <button id="{{ $id }}" type="button" modal="true" {{ $attributes }}
                class="btn btn-primary d-flex align-items-center">
                <i class="fas fa-user-plus me-2"></i> {{ $title }}
            </button>
        @endif

        @if ($print == true)
            <button type="button" class="btn btn-info d-flex align-items-center" onclick="printTable()">
                <i class="fas fa-print me-2"></i> {{ __('serchTool/serchTool.PRINT') }}
            </button>
        @endif
    </div>

    {{-- Right  Filter and Total Member and Total Page --}}
    <div class="d-flex gap-2 flex-wrap">
        <div class="d-flex gap-2">
            <div>
                @if ($date_time == true)
                    <x-form.input id="date_time" name="date_time" type="date" value="{{ now()->format('Y-m-d') }}" />
                @endif
            </div>
            <div>
                @if ($branch_id == true)
                    <x-form.select id="branch_id" name="branch_id" placeholder="Select Branch" default="true"
                        :options="$branches" />
                @endif
            </div>
        </div>
        @if ($filter == true)
            <button id="filter" class="btn btn-secondary d-flex align-items-center" type="button">
                <i class="fas fa-filter me-2"></i> {{ __('serchTool/serchTool.FILTER') }}
            </button>
        @endif

    </div>
</div>
