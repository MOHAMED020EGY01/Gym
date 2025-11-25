@extends('dashboard.layouts.app')
@section('title', __('title/title.ATTENDANCE_RECORD'))
@section('content')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/SearchTool/Search.css') }}">

    <style>
        .toast-message {
            position: fixed;
            top: 20px;
            right: 20px;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(112, 45, 45, 0.15);
            z-index: 9999;
            opacity: 1;
            transition: opacity 0.5s ease-out;
            overflow: hidden;
            min-width: 250px;
        }

        .toast-message.hide {
            opacity: 0;
            pointer-events: none;
        }

        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            background-color: rgba(255, 255, 255, 0.7);
            width: 100%;
            animation: toastProgress 3s linear forwards;
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        @keyframes toastProgress {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }
    </style>
@endsection


<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 shadow-sm rounded-4">

                {{-- ---------- ToolBar ------------- --}}

                <x-searchTool.Toolbar Total="{{ $Total }}" :filter="true" :print="true" :add="true"
                    id="attendanceRecordAddBtn" data-bs-toggle="modal" data-bs-target="#recordSubscriberModal"
                    title="{{ __('attendanceRecord.ADD_ATTENDANCE_RECORD') }}" />


                {{-- ---------- Search Tool ------------- --}}

                <form id="search-form" class="search-tool-hide rtl" action="{{ URL::current() }}" method="GET"
                    class="row gy-3">
                    <div class="card shadow-sm p-4 rounded-3">
                        <x-searchTool.search-tool SearchByCode="true" SearchByBranch="true" SearchByName="true"
                            SearchByPhone="true" :branches="$branches" widthBranch="col-lg-6 col-md-6 col-12"
                            widthName="col-lg-6 col-md-6 col-12" widthPhone="col-lg-6 col-md-6 col-12" />
                    </div>
                </form>

                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0 d-none d-md-block">
                        <table class="table align-items-center mb-0">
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
                                                <i class="fas fa-male text-primary"
                                                    title="{{ __('subscriber.MALE') }}"></i>
                                            @elseif(strtolower($record->subscriber->Gender) === 'female')
                                                <i class="fas fa-female text-danger"
                                                    title="{{ __('subscriber.FEMALE') }}"></i>
                                            @endif
                                            {{ $record->subscriber->name }}

                                        </td>
                                        <td>{{ $record->subscriber->phone }}</td>
                                        <td>{{ $record->subscriber->branche->name }}</td>
                                        <td>{{ $record->date_time }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="fa-solid fa-info-circle me-1"></i> {{ __('subscriber.NO_DATA_AVAILABLE') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- عرض للجوال --}}
                    <div class="d-md-none p-2 bg-body-secondary text-body rounded-3 shadow-sm">
                        @forelse ($records as $record)
                            <div class="card mb-3 shadow-sm rounded-3">
                                <div class="card-body">
                                    <p><strong>Code:</strong> {{ $record->subscriber->code }}</p>
                                    <p><strong>Name:</strong> {{ $record->subscriber->name }}</p>
                                    <p><strong>Phone:</strong> {{ $record->subscriber->phone }}</p>
                                    <p><strong>Gender:</strong> {{ $record->subscriber->Gender }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center">{{ __('subscriber.NO_DATA_AVAILABLE') }}</div>
                        @endforelse
                    </div>

                    {{-- روابط الصفحات --}}
                    <div class="mt-3 d-flex justify-content-center">
                        {{ $records->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Model Attendance Search --}}
@include('dashboard.attendanceRecord.ModelSercshAttendance')


@section('scripts')
    <script src="{{ asset(path: 'js/General_Search/serah.js') }}"></script>
    <script src="{{ asset('js/AttendanceRecord/attendanceRecord.js') }}"></script>
@endsection
@endsection
