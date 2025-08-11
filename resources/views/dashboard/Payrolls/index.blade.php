@extends('dashboard.layouts.app')

@section('title', __('title/title.PAY_ROLLS') . "")
@section('content')

<table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">date</th>
      <th scope="col">Total Amount Due</th>
      <th scope="col">Total Paid</th>
      <th scope="col">Details</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($payrolls as $payroll)
    <tr>
      <th scope="row">{{ $loop->iteration }}</th>
      <td>{{ $payroll->date }}</td>
      <td>{{ $payroll->total_amount }}</td>
      <td>{{ $payroll->total_paid }}</td>
      <td><a href="{{ route('payrolls.show', $payroll->date) }}"><i class="fa-solid fa-caret-right"></i></a></td>
      
    </tr>
    @endforeach

  </tbody>
</table>
@endsection