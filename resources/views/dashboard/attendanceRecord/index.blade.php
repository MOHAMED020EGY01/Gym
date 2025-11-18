@extends('dashboard.layouts.app')
@section('title', __('title/title.ATTENDANCE_RECORD'))
@section('content')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/Model/style.css') }}">
<style>
    #search-form {
        overflow: hidden;
        max-height: 0;
        opacity: 0;
        transition: all 0.5s ease-in-out;
    }

    #search-form.show {
        max-height: 500px;
        opacity: 1;
        padding-top: 15px;
        padding-bottom: 15px;
    }

    /* تأثير Hover على الصفوف داخل الجداول */
    .table tbody tr:hover {
        background-color: rgba(87, 99, 100, 0.17);
        /* اللون الذي يظهر عند التمرير فوق الصف */
        cursor: pointer;
        /* لتغيير المؤشر عند المرور على الصف */
    }
</style>

@endsection


<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!--------------------------- Search Tool------------------------------- -->
            <div class="card mb-4 shadow-sm rounded-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <button class="btn btn-sm btn-secondary" type="button" onclick="toggleSearch()"><i class="fas fa-filter"></i></button>
                        <span class="bg-primary text-white py-2 px-3 rounded-3" style="font-size: 12px;">Total: {{ $recordsAll }}</span>
                        <span data-bs-toggle="modal" data-bs-target="#recordSubscriberModal" style="font-size: 14px;" type="button" class="d-flex align-items-center">
                            <i class="fas fa-user-plus me-2" ></i> Record subscriber
                        </span>
                    </div>
                    <div id="search-form" class="search-tool-hide">
                        <form action="{{ URL::current() }}" method="GET" class="row gy-3">
                            {{-- الفرع --}}
                            <div class="col-md-6 col-lg-6 col-12">
                                <div class="d-flex align-items-stretch gap-2">
                                    <select name="branche" class="form-select">
                                        <option value="" selected disabled>branches</option>
                                        @foreach ($branches as $branche)
                                        <option value="{{ $branche->id }}" {{ request('branche') == $branche->id ? 'selected' : '' }}>{{ $branche->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" name="search_by" value="branche" class="btn btn-outline-primary">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- زر إعادة التهيئة --}}
                            <div class="col-md-6 col-12 col-lg-1 text-end">
                                <button type="reset" onclick="location.href='{{ URL::current() }}'" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo-alt"></i>
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
                <!--------------------------- END Search Tool------------------------------- -->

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
                                        @if(strtolower($record->subscriber->Gender) === 'male')
                                        <i class="fas fa-male text-primary" title="{{ __('subscriber.MALE') }}"></i>
                                        @elseif(strtolower($record->subscriber->Gender) === 'female')
                                        <i class="fas fa-female text-danger" title="{{ __('subscriber.FEMALE') }}"></i>
                                        @endif
                                        {{ $record->subscriber->name }}

                                    </td>
                                    <td>{{ $record->subscriber->phone }}</td>
                                    <td>{{ $record->subscriber->branche->name }}</td>
                                    <td>{{ $record->date_time}}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">{{ __('subscriber.NO_DATA_AVAILABLE') }}</td>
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















<div class="modal fade" id="recordSubscriberModal" tabindex="-1" aria-labelledby="recordSubscriberModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="recordSubscriberModalLabel">{{ __('subscriber.ADD_NEW_SUBSCRIBER') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="subscriberForm" method="POST" action="javascript:void(0)">
                @csrf
                <div class="modal-body">
                    <!-- Navbar for searching options -->
                    <ul class="nav nav-tabs" id="searchTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="searchByCodeTab" data-bs-toggle="tab" href="#searchByCode" role="tab" aria-controls="searchByCode" aria-selected="true">{{ __('subscriber.SEARCH_BY_CODE') }}</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="searchByPhoneTab" data-bs-toggle="tab" href="#searchByPhone" role="tab" aria-controls="searchByPhone" aria-selected="false">{{ __('subscriber.SEARCH_BY_PHONE') }}</a>
                        </li>
                    </ul>
                    <div class="tab-content mt-3" id="searchTabContent">
                        <!-- Search by Code -->
                        <div class="tab-pane fade" id="searchByCode" role="tabpanel" aria-labelledby="searchByCodeTab">
                            <div class="mb-3">
                                <label for="searchCode" class="form-label">{{ __('subscriber.CODE') }}</label>
                                <input type="text" class="form-control" id="searchCode" name="search_code">
                                <button type="button" class="btn btn-info mt-2" id="searchByCodeBtn">{{ __('subscriber.SEARCH') }}</button>
                            </div>
                        </div>
                        <!-- Search by Phone -->
                        <div class="tab-pane fade" id="searchByPhone" role="tabpanel" aria-labelledby="searchByPhoneTab">
                            <div class="mb-3">
                                <label for="searchPhone" class="form-label">{{ __('subscriber.PHONE_NUMBER') }}</label>
                                <input type="text" class="form-control" id="searchPhone" name="search_phone">
                                <button type="button" class="btn btn-info mt-2" id="searchByPhoneBtn">{{ __('subscriber.SEARCH') }}</button>
                            </div>
                        </div>
                    </div>

                    <!-- مكان لعرض الرسالة -->
                    <p id="modalMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('subscriber.CANCEL') }}</button>
                    <button type="button" id="createRecordBtn" class="btn btn-primary">{{ __('subscriber.CREATE') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- CDN الخاص بـ jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- إضافة كود JavaScript -->





<!-- Search Tool -->
@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- إضافة كود JavaScript -->
<script>
    $(document).ready(function() {
        // عندما يتم الضغط على زر البحث عن الكود
        $('#searchByCodeBtn').click(function() {
            let searchCode = $('#searchCode').val();
            
            if (searchCode !== '') {
                $.ajax({
                    url: `{{ route('recordSearch') }}`,
                    type: 'GET',
                    data: { search_code: searchCode },
                    success: function(response) {
                        // عرض الرسالة في الـ Modal بناءً على النتيجة
                        if (response.exists) {
                            $('#modalMessage').text(response.message);
                        } else {
                            $('#modalMessage').text(response.message);
                        }
                        $('#recordSubscriberModal').modal('show');
                    }
                });
            } else {
                alert("Please enter a code to search.");
            }
        });

        // عندما يتم الضغط على زر البحث عن الهاتف
        $('#searchByPhoneBtn').click(function() {
            let searchPhone = $('#searchPhone').val();
            
            if (searchPhone !== '') {
                $.ajax({
                    url: `{{ route('recordSearch') }}`,
                    type: 'GET',
                    data: { search_phone: searchPhone },
                    success: function(response) {
                        // عرض الرسالة في الـ Modal بناءً على النتيجة
                        if (response.exists) {
                            $('#modalMessage').text(response.message);
                        } else {
                            $('#modalMessage').text(response.message);
                        }
                        $('#recordSubscriberModal').modal('show');
                    }
                });
            } else {
                alert("Please enter a phone number to search.");
            }
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    let selectedSubscriber = null; 

 
    document.getElementById('searchByCodeBtn').addEventListener('click', function () {
        let searchCode = document.getElementById('searchCode').value;
        
        fetch(`/recordSearch?search_code=${searchCode}`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.exists) {
                selectedSubscriber = data;
                console.log(selectedSubscriber);
                document.getElementById('modalMessage').textContent = 'Found: ' + data.name;
            } else {
                document.getElementById('modalMessage').textContent = 'Not Found';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('modalMessage').textContent = 'Error occurred';
        });
    });

    document.getElementById('searchByPhoneBtn').addEventListener('click', function () {
        let searchPhone = document.getElementById('searchPhone').value;
        
        fetch(`/recordSearch?search_phone=${searchPhone}`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.exists) {
                selectedSubscriber = data;
                console.log(selectedSubscriber);
                document.getElementById('modalMessage').textContent = 'Found: ' + data.name;
            } else {
                document.getElementById('modalMessage').textContent = 'Not Found';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('modalMessage').textContent = 'Error occurred';
        });
    });

    // عند الضغط على زر "Create"
    document.getElementById('createRecordBtn').addEventListener('click', function () {
        if (!selectedSubscriber) {
            alert('Please select a subscriber first!');
            return;
        }

        let formData = new FormData();
        formData.append('subscriber_id', selectedSubscriber.id);
        formData.append('branches_id', selectedSubscriber.subscriber.branche_id);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        console.log(selectedSubscriber)
        fetch(`{{ route('createRecord') }}`, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Record Created Successfully!');
                $('#recordSubscriberModal').modal('hide');
            } else {
                alert('Failed to create record');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error occurred');
        });
    });
});

</script>


<script>
    function toggleSearch() {
        const form = document.getElementById('search-form');
        form.classList.toggle('show');
    }
</script>


@endsection

@endsection