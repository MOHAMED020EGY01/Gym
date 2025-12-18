@extends('dashboard.layouts.app')
@section('title', __('title/title.MEMBERS') . " " ."($subscribersAll)")
@section('content')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
    </link>
    <link rel="stylesheet" href="{{ asset('css/SearchTool/Search.css') }}">

@endsection


<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            {{-- ---------- Toolbar ------------- --}}
            <x-searchTool.toolbar filter="true" print="true" />
            {{-- ---------- Search Tool ------------- --}}
            <form id="search-form" class="search-tool-hide rtl" action="{{ URL::current() }}" method="GET"
                class="row gy-3">
                <div class="card shadow-sm p-4 rounded-3">
                    <x-searchTool.search-tool SearchByBranch="true" SearchByName="true" SearchByPhone="true"
                        SearchByGender="true" SearchByCode="true" :branches="$branches" :gender="$gender"
                        widthBranch="col-lg-6 col-md-6 col-12" widthName="col-lg-6 col-md-6 col-12"
                        widthPhone="col-lg-6 col-md-6 col-12" />
                </div>
            </form>
            <!--------------------------- END Search Tool------------------------------- -->

            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0 d-none d-md-block rtl">
                    <table id="tablePrint" class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('members/member.CODE') }}</th>
                                <th>{{ __('members/member.NAME') }}</th>
                                <th>{{ __('members/member.PHONE') }}</th>
                                <th>{{ __('members/member.BRANCH') }}</th>
                                <th>{{ __('members/member.JOIN_IN') }}</th>
                                <th>Plan...</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($subscribers as $subscriber)
                                <tr>
                                    <td>{{ $subscriber->code }}</td>
                                    <td>

                                        @if (strtolower($subscriber->Gender) === 'male')
                                            <i class="fas fa-male text-primary"
                                                title="{{ __('subscriber.MALE') }}"></i>
                                        @elseif(strtolower($subscriber->Gender) === 'female')
                                            <i class="fas fa-female text-danger"
                                                title="{{ __('subscriber.FEMALE') }}"></i>
                                        @endif
                                        {{ $subscriber->name }}
                                    </td>
                                    <td>{{ $subscriber->phone }}</td>
                                    <td>{{ $subscriber->branche->name }}</td>
                                    <td>{{ $subscriber->created_at }}</td>
                                    <td>
                                        <a href="{{ route('allPlan', [$subscriber->id]) }}"
                                            title="{{ __('subscribers/subscriber.PLAN_SUBSCRIBER') }}">
                                            <i @class(['fas', 'fa-calendar-check', 'text-primary', 'me-2'])></i>
                                        </a>
                                        <button class="btn btnShowDetails"
                                        data-id="{{ $subscriber->id }}"
                                        >
                                        <i @class(['fas', 'fa-eye', 'text-success', 'me-2'])></i>
                                    </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fa-solid fa-info-circle me-1"></i> {{ __('members/member.NO_DATA_AVAILABLE') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- عرض للجوال --}}
                <div class="d-md-none p-2 bg-body-secondary text-body rounded-3 shadow-sm">
                    @forelse ($subscribers as $subscriber)
                        <div class="card mb-3 shadow-sm rounded-3">
                            <div class="card-body rtl">
                                <p><strong>{{ __('members/member.CODE') }} : </strong> {{ $subscriber->code }}</p>
                                <p><strong>{{ __('members/member.NAME') }} : </strong> {{ $subscriber->name }}</p>
                                <p><strong>{{ __('members/member.PHONE') }} : </strong> {{ $subscriber->phone }}</p>
                                <p><strong>{{ __('members/member.JOIN_IN') }} : </strong>
                                    {{ $subscriber->created_at }}</p>
                                <p><strong>{{ __('members/member.GENDER') }} : </strong> {{ $subscriber->Gender }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center">{{ __('members/member.NO_DATA_AVAILABLE') }}</div>
                    @endforelse
                </div>

                {{-- روابط الصفحات --}}
                <div class="mt-3 d-flex justify-content-center">
                    {{ $subscribers->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>


@include('dashboard.subscriber.members.modal.ModalShowSubscriber')
<!-- Search Tool -->
@section('scripts')
    <script src="{{ asset(path: 'js/General_Search/serah.js') }}"></script>
    <script>
        $(".btnShowDetails").on("click", function () {
            const id = $(this).data("id");
            $.ajax({
                url: "{{ route('members.show', ':id') }}".replace(':id', id),
                type: 'GET',
                success: function (response) {
                    $("#showSubscriberModal").modal("show");
                    $("#nameShow").text(response.name);
                    $("#phoneShow").text(response.phone);
                    $("#brancheShow").text(response.branche);

                    response.AttendanceRecords.forEach((record) => {
                        console.log(record);
                        $("#tableShowDetailsMemberAttendanceRecords tbody").append(
                            `<tr>
                                <td>${record.date_time}</td>
                                <td>${record.branche.name}</td>
                                <td>${record.standardRecord}</td>
                            </tr>`
                        );
                    });
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        });
    </script>
@endsection
@endsection
