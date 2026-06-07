<!DOCTYPE html>
<html>
<head>
    <title>Monthly Finance Report</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, Helvetica, sans-serif;
            background:#f4f6f9;
            padding:20px;
        }

        .container{
            max-width:1600px;
            margin:auto;
            background:white;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
            overflow:hidden;
        }

        .header{
            background:#1f2937;
            color:white;
            padding:20px;
        }

        .header h2{
            margin:0;
        }

        .section{
            padding:20px;
        }

        .upload-box{
            display:flex;
            gap:10px;
            align-items:center;
        }

        input[type=file]{
            flex:1;
        }

        .btn{
            padding:10px 15px;
            border:none;
            cursor:pointer;
            border-radius:5px;
            text-decoration:none;
            color:white;
        }

        .btn-success{
            background:#16a34a;
        }

        .btn-primary{
            background:#2563eb;
        }

        .btn-secondary{
            background:#6b7280;
        }

        .filters{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:15px;
        }

        select,input{
            width:100%;
            padding:8px;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
            margin-top:20px;
        }

        .card{
            background:white;
            border-left:5px solid #2563eb;
            padding:15px;
            box-shadow:0 1px 4px rgba(0,0,0,.1);
        }

        .card h3{
            margin-bottom:10px;
            color:#374151;
        }

        .card p{
            font-size:22px;
            font-weight:bold;
            color:#16a34a;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table th{
            background:#2563eb;
            color:white;
            padding:10px;
            text-align:left;
        }

        table td{
            padding:8px;
            border-bottom:1px solid #ddd;
            font-size:13px;
        }

        table tr:hover{
            background:#f9fafb;
        }

        .alert-success{
            background:#d1fae5;
            color:#065f46;
            padding:10px;
            margin:20px;
            border-radius:5px;
        }

        .alert-error{
            background:#fee2e2;
            color:#991b1b;
            padding:10px;
            margin:20px;
            border-radius:5px;
        }

        .pagination{
            padding:20px;
        }

    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h2>📊 Monthly Finance Management</h2>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <!-- Upload Section -->
    <div class="section">

        <form action="{{ route('monthly_fincance.upload') }}"
              method="POST"
              enctype="multipart/form-data"
              class="upload-box">

            @csrf

            <input type="file"
                   name="file"
                   required
                   accept=".xlsx,.xls,.csv">

            <button class="btn btn-success">
                Upload Excel
            </button>

            <a href="{{ route('monthly_fincance.pdf') }}"
               class="btn btn-primary">
                Download PDF
            </a>

        </form>

    </div>

    <!-- Filter Section -->
    <div class="section">

        <form method="GET"
              action="{{ route('monthly_fincance.index') }}">

            <div class="filters">

                <select name="subject">
                    <option value="">All Subjects</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject }}"
                            {{ request('subject')==$subject?'selected':'' }}>
                            {{ $subject }}
                        </option>
                    @endforeach
                </select>

                <select name="one_head">
                    <option value="">One Head</option>
                    @foreach($oneHeads as $head)
                        <option value="{{ $head }}"
                            {{ request('one_head')==$head?'selected':'' }}>
                            {{ $head }}
                        </option>
                    @endforeach
                </select>

                <select name="month">
                    <option value="">Month</option>
                    @foreach($months as $month)
                        <option value="{{ $month }}"
                            {{ request('month')==$month?'selected':'' }}>
                            {{ $month }}
                        </option>
                    @endforeach
                </select>

                <select name="program">
                    <option value="">Program</option>
                    @foreach($programs as $program)
                        <option value="{{ $program }}"
                            {{ request('program')==$program?'selected':'' }}>
                            {{ $program }}
                        </option>
                    @endforeach
                </select>

                <select name="project">
                    <option value="">Project</option>
                    @foreach($projects as $project)
                        <option value="{{ $project }}"
                            {{ request('project')==$project?'selected':'' }}>
                            {{ $project }}
                        </option>
                    @endforeach
                </select>

                <select name="object">
                    <option value="">Object</option>
                    @foreach($objects as $object)
                        <option value="{{ $object }}"
                            {{ request('object')==$object?'selected':'' }}>
                            {{ $object }}
                        </option>
                    @endforeach
                </select>

            </div>

            <br>

            <button class="btn btn-primary">
                Apply Filters
            </button>

            <a href="{{ route('monthly_fincance.clear') }}"
               class="btn btn-secondary">
                Clear
            </a>

        </form>

    </div>

    <!-- Statistics -->

    <div class="section">

        <div class="stats">

            <div class="card">
                <h3>Total Cash</h3>
                <p>{{ number_format($totalCash,2) }}</p>
            </div>

            <div class="card">
                <h3>Total XE</h3>
                <p>{{ number_format($totalXe,2) }}</p>
            </div>

            <div class="card">
                <h3>Total Cash + XE</h3>
                <p>{{ number_format($totalCashXe,2) }}</p>
            </div>

        </div>

    </div>

    <!-- Data Table -->

    <div class="section">

        <table>

            <thead>

            <tr>
                <th>ID</th>
                <th>Subject</th>
                <th>One Head</th>
                <th>Month</th>
                <th>S/N</th>
                <th>DR/CR Code</th>
                <th>Two Head</th>
                <th>Program</th>
                <th>Project</th>
                <th>Sub Project</th>
                <th>Object</th>
                <th>Item</th>
                <th>Funding</th>
                <th>DR/CR</th>
                <th>Cash+XE</th>
                <th>Three Head</th>
                <th>Imprest Acc No</th>
                <th>Cash</th>
                <th>XE</th>
            </tr>

            </thead>

            <tbody>

            @forelse($records as $row)

                <tr>

                    <td>{{ $row->id }}</td>
                    <td>{{ $row->subject }}</td>
                    <td>{{ $row->one_head }}</td>
                    <td>{{ $row->month }}</td>
                    <td>{{ $row->sn }}</td>
                    <td>{{ $row->dr_cr_code }}</td>
                    <td>{{ $row->two_head }}</td>
                    <td>{{ $row->program }}</td>
                    <td>{{ $row->project }}</td>
                    <td>{{ $row->sub_project }}</td>
                    <td>{{ $row->object }}</td>
                    <td>{{ $row->item }}</td>
                    <td>{{ $row->funding }}</td>
                    <td>{{ $row->dr_cr }}</td>
                    <td>{{ number_format($row->cash_xe,2) }}</td>
                    <td>{{ $row->three_head }}</td>
                    <td>{{ $row->imprest_acc_no }}</td>
                    <td>{{ number_format($row->cash,2) }}</td>
                    <td>{{ number_format($row->xe,2) }}</td>

                </tr>

            @empty

                <tr>
                    <td colspan="19" style="text-align:center;">
                        No Records Found
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $records->links() }}
    </div>

</div>

</body>
</html>