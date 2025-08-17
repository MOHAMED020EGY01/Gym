<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        body {
            font-family: 'amiri', sans-serif;
            direction: rtl;
            text-align: right;
            background-color: #f9f9f9;
            color: #333;
            margin: 20px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 30px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px 12px;
        }

        th,#iteration {
            background-color: #2c3e50;
            color: #fff;
            text-align: center;
        }

        td {
            text-align: center;
            
        }

        #tdName {
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tbody tr:hover {
            background-color: #e0f7fa;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

    <h1>Report Payroll Date {{$date }}</h1>

    @foreach ($payrollDate->chunk(20) as $chunk)
        <table>
            <thead>
            <tr>
                <th>Paid Salary</th>
                <th>Amount Due</th>
                <th>phone</th>
                <th>Employee Name</th>
                <th>#</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($chunk as $payroll)
            <tr>
                <td>{{ number_format($payroll->paid_salary,2) }}</td>
                <td>{{ number_format($payroll->amount_due,2) }}</td>
                <td>{{ $payroll->employee->phone }}</td>
                <td id="tdName">{{ $payroll->employee->name }}</td>
                <td id="iteration">{{ $loop->iteration }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if (!$loop->last)
        <div class="page-break"></div>
    @endif
    @endforeach


</body>

</html>