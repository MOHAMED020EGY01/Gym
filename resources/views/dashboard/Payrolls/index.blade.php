@extends('dashboard.layouts.app')

@section('title', __('title/title.PAY_ROLLS'))
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/SearchTool/Search.css') }}">
@endsection
@section('content')
    <div class="container-fluid">
        {{-- Search --}}
        {{-- ---------- Toolbar ------------- --}}
        <x-searchTool.toolbar Total="" TotalPage="" filter="true" print="true" />
        {{-- ---------- Search Tool ------------- --}}
        <form id="search-form" class="search-tool-hide rtl" action="{{ URL::current() }}" method="GET" class="row gy-3">
            <div class="card shadow-sm p-4 rounded-3 w-50">
                <x-searchTool.search-tool SearchByDateFrom="true" SearchByDateTo="true" widthDateTo="col-12"
                    widthDateFrom="col-12" />
            </div>
        </form>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Total Amount Due</th>
                    <th>Total Paid</th>
                    <th>Total Empoyee</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payrolls as $payroll)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $payroll->date }}</td>
                        <td class="text-danger fw-semibold">{{ number_format($payroll->total_amount, 2) }}</td>
                        <td class="text-success fw-semibold">{{ number_format($payroll->total_paid, 2) }}</td>
                        <td>{{ $payroll->total_employee }}</td>
                        <td>
                            <a href="{{ route('payrolls.show', $payroll->date) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fa-solid fa-caret-right"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="fa-solid fa-info-circle me-1"></i> No payroll records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="card-footer bg-white:dark">
            {{ $payrolls->withQueryString()->links() }}
        </div>
    </div>

    @section('scripts')
        <script src="{{ asset(path: 'js/General_Search/serah.js') }}"></script>
    @endsection
@endsection
