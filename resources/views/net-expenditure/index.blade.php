<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Net Allocation Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .table-responsive {
            overflow-x: auto;
        }
        .filters-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .totals-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: white;
        }
        .totals-section .card {
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
        }
        .table th {
            background-color: #343a40;
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .allocation-cell {
            background-color: #d4edda;
            font-weight: bold;
        }
        .net-allocation-cell {
            background-color: #cce5ff;
            font-weight: bold;
        }
        .fr66p-cell {
            background-color: #fff3cd;
        }
        .fr66m-cell {
            background-color: #f8d7da;
        }
        .supplementary-cell {
            background-color: #d1ecf1;
        }
        .debit-cell {
            background-color: #f5c6cb;
        }
        .other-dept-cell {
            background-color: #e2d5f5;
        }
        .surcharges-cell {
            background-color: #fce4ec;
        }
        .other-dept-surcharges-cell {
            background-color: #e8daef;
        }
        .net-expenditure-cell {
            background-color: #ffe0b3;
        }
        .cumulative-expenditure-cell {
            background-color: #b8e0d4;
        }
        .balance-cell {
            background-color: #d4f5f5;
            font-weight: bold;
        }
        .positive-balance {
            color: #28a745;
        }
        .negative-balance {
            color: #dc3545;
        }
        .card-header {
            background-color: #28a745;
            color: white;
            font-weight: bold;
        }
        .alert {
            animation: slideDown 0.5s ease-out;
        }
        @keyframes slideDown {
            from {
                transform: translateY(-100px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        .btn-group {
            gap: 5px;
        }
        .filter-label {
            font-weight: 600;
            margin-bottom: 5px;
        }
        .info-badge {
            font-size: 12px;
            margin-left: 10px;
        }
        .table thead th {
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <div class="container-fluid mt-4">
        <h1 class="mb-4">
            <i class="fas fa-chart-line"></i> Net Allocation Report
        </h1>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Upload Form -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-upload"></i> Upload Budget File
            </div>
            <div class="card-body">
                <form action="{{ route('budget.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                            <small class="text-muted">Supported formats: .xlsx, .xls, .csv</small>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-cloud-upload-alt"></i> Upload & Import
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="filters-section">
            <h5><i class="fas fa-filter"></i> Filter Records</h5>
            <form method="GET" action="{{ route('net-expenditure.index') }}" class="row g-3">
                <div class="col-md-2">
                    <label class="filter-label"><i class="fas fa-building"></i> Head</label>
                    <select name="head" class="form-control">
                        <option value="">All Heads</option>
                        @foreach($heads as $head)
                            <option value="{{ $head }}" {{ request('head') == $head ? 'selected' : '' }}>{{ $head }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="filter-label"><i class="fas fa-code-branch"></i> Program</label>
                    <select name="program" class="form-control">
                        <option value="">All Programs</option>
                        @foreach($programs as $program)
                            <option value="{{ $program }}" {{ request('program') == $program ? 'selected' : '' }}>{{ $program }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="filter-label"><i class="fas fa-project-diagram"></i> Project</label>
                    <select name="project" class="form-control">
                        <option value="">All Projects</option>
                        @foreach($projects as $project)
                            <option value="{{ $project }}" {{ request('project') == $project ? 'selected' : '' }}>{{ $project }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="filter-label"><i class="fas fa-calendar"></i> Month</label>
                    <select name="month" class="form-control">
                        <option value="">Select Month</option>
                        @foreach($months as $month)
                            <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>{{ $month }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="filter-label"><i class="fas fa-calendar-year"></i> Year</label>
                    <select name="year" class="form-control">
                        <option value="">Select Year</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="filter-label">&nbsp;</label>
                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Apply
                        </button>
                        <a href="{{ route('net-expenditure.clear') }}" class="btn btn-secondary">
                            <i class="fas fa-eraser"></i> Clear
                        </a>
                        <a href="{{ route('net-expenditure.pdf') }}?{{ http_build_query(request()->all()) }}" class="btn btn-danger" target="_blank">
                            <i class="fas fa-file-pdf"></i> PDF
                        </a>
                        <a href="{{ route('net-expenditure.export') }}?{{ http_build_query(request()->all()) }}" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> CSV
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Selected Filters Info -->
        @if(request('head') || request('program') || request('project') || request('month') || request('year'))
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> 
                <strong>Selected Filters:</strong>
                @if(request('head')) <span class="badge bg-primary">Head: {{ request('head') }}</span> @endif
                @if(request('program')) <span class="badge bg-primary">Program: {{ request('program') }}</span> @endif
                @if(request('project')) <span class="badge bg-primary">Project: {{ request('project') }}</span> @endif
                @if(request('month')) <span class="badge bg-primary">Month: {{ request('month') }}</span> @endif
                @if(request('year')) <span class="badge bg-primary">Year: {{ request('year') }}</span> @endif
            </div>
        @endif

        <!-- Formula Info -->
        @if(request('month'))
            <div class="alert alert-success">
                <i class="fas fa-calculator"></i> 
                <strong>Calculation Formulas:</strong><br>
                NET ALLOCATION = Budget AMOUNT + Σ FR66P - Σ FR66M + Σ Supplementary Amount<br>
                NET EXPENDITURE = Debit + Other Dept Debit - Surcharges - Other Dept Surcharges (Selected Month Only)<br>
                CUMULATIVE EXPENDITURE = Σ (Debit + Other Dept Debit - Surcharges - Other Dept Surcharges) from Month 1 to {{ request('month') }}<br>
                <strong>BALANCE = NET ALLOCATION - CUMULATIVE EXPENDITURE</strong>
                <span class="info-badge">(Cumulative from Month 1 to {{ request('month') }})</span>
            </div>
        @else
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> 
                <strong>Note:</strong> Please select Month to view all calculation columns.
            </div>
        @endif

        <!-- Totals Section -->
        <div class="totals-section">
            <div class="row">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-tasks"></i> Total Allocation</h6>
                            <h4>{{ number_format($totalAllocation, 2) }}</h4>
                        </div>
                    </div>
                </div>
                @if(request('month'))
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-plus-circle"></i> FR66P (Total)</h6>
                            <h4>{{ number_format($totalFR66P, 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-minus-circle"></i> FR66M (Total)</h6>
                            <h4>{{ number_format($totalFR66M, 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-plus-circle"></i> Supplementary (Total)</h6>
                            <h4>{{ number_format($totalSupplementary, 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mt-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-money-bill"></i> Total DEBIT</h6>
                            <h4>{{ number_format($totalDebit, 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mt-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-building"></i> Other Dept Debit</h6>
                            <h4>{{ number_format($totalOtherDeptDebit, 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mt-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-percent"></i> Total SURCHARGES</h6>
                            <h4>{{ number_format($totalSurcharges, 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mt-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-building"></i> Other Dept Surcharges</h6>
                            <h4>{{ number_format($totalOtherDeptSurcharges, 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mt-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-chart-line"></i> Total NET EXPENDITURE</h6>
                            <h4>{{ number_format($totalNetExpenditure, 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mt-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-chart-line"></i> Total CUMULATIVE EXPENDITURE</h6>
                            <h4>{{ number_format($totalCumulativeExpenditure, 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mt-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-chart-line"></i> Total NET ALLOCATION</h6>
                            <h4>{{ number_format($totalNetAllocation, 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mt-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-balance-scale"></i> Total BALANCE</h6>
                            <h4 class="{{ $totalBalance >= 0 ? 'positive-balance' : 'negative-balance' }}">{{ number_format($totalBalance, 2) }}</h4>
                        </div>
                    </div>
                </div>
                @else
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-body text-center">
                            <h5><i class="fas fa-tasks"></i> Total Budget Allocation</h5>
                            <h2 class="display-6">{{ number_format($totalAllocation, 2) }}</h2>
                            <small class="text-muted">Select Month to view all calculations</small>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Records Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="40">#</th>
                        <th width="100">Object Code</th>
                        <th>Object Name</th>
                        <th width="100">Sub Project</th>
                        <th width="150">Allocation (Budget)</th>
                        <th width="120">FR66P (Total) (Rs)</th>
                        <th width="120">FR66M (Total) (Rs)</th>
                        <th width="140">Supplementary (Total) (Rs)</th>
                        <th width="120">DEBIT (Rs)</th>
                        <th width="140">OTHER DEPT DEBIT (Rs)</th>
                        <th width="120">SURCHARGES (Rs)</th>
                        <th width="140">OTHER DEPT SURCHARGES (Rs)</th>
                        <th width="140">NET EXPENDITURE (Rs)</th>
                        <th width="150">CUMULATIVE EXPENDITURE (Rs)</th>
                        <th width="150">NET ALLOCATION (Rs)</th>
                        <th width="120">BALANCE (Rs)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $index => $record)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $record->object }}</strong></td>
                            <td>{{ $record->objname ?? 'N/A' }}</td>
                            <td>{{ $record->subproj ?? 'N/A' }}</td>
                            <td class="allocation-cell">{{ number_format($record->allocation, 2) }}</td>
                            <td class="fr66p-cell">{{ number_format($record->fr66p ?? 0, 2) }}</td>
                            <td class="fr66m-cell">{{ number_format($record->fr66m ?? 0, 2) }}</td>
                            <td class="supplementary-cell">{{ number_format($record->supplementary ?? 0, 2) }}</td>
                            <td class="debit-cell">{{ number_format($record->debit ?? 0, 2) }}</td>
                            <td class="other-dept-cell">{{ number_format($record->other_dept_debit ?? 0, 2) }}</td>
                            <td class="surcharges-cell">{{ number_format($record->surcharges ?? 0, 2) }}</td>
                            <td class="other-dept-surcharges-cell">{{ number_format($record->other_dept_surcharges ?? 0, 2) }}</td>
                            <td class="net-expenditure-cell">{{ number_format($record->net_expenditure ?? 0, 2) }}</td>
                            <td class="cumulative-expenditure-cell">{{ number_format($record->cumulative_expenditure ?? 0, 2) }}</td>
                            <td class="net-allocation-cell">{{ number_format($record->net_allocation ?? $record->allocation, 2) }}</td>
                            <td class="balance-cell {{ ($record->balance ?? 0) >= 0 ? 'positive-balance' : 'negative-balance' }}">
                                {{ number_format($record->balance ?? 0, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="16" class="text-center">
                                <i class="fas fa-database"></i> No records found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if(count($records) > 0)
                <tfoot class="table-secondary">
                    <tr style="font-weight: bold;">
                        <td colspan="4" class="text-end"><strong>GRAND TOTAL:</strong></td>
                        <td class="allocation-cell"><strong>{{ number_format($totalAllocation, 2) }}</strong></td>
                        <td class="fr66p-cell"><strong>{{ number_format($totalFR66P, 2) }}</strong></td>
                        <td class="fr66m-cell"><strong>{{ number_format($totalFR66M, 2) }}</strong></td>
                        <td class="supplementary-cell"><strong>{{ number_format($totalSupplementary, 2) }}</strong></td>
                        <td class="debit-cell"><strong>{{ number_format($totalDebit, 2) }}</strong></td>
                        <td class="other-dept-cell"><strong>{{ number_format($totalOtherDeptDebit, 2) }}</strong></td>
                        <td class="surcharges-cell"><strong>{{ number_format($totalSurcharges, 2) }}</strong></td>
                        <td class="other-dept-surcharges-cell"><strong>{{ number_format($totalOtherDeptSurcharges, 2) }}</strong></td>
                        <td class="net-expenditure-cell"><strong>{{ number_format($totalNetExpenditure, 2) }}</strong></td>
                        <td class="cumulative-expenditure-cell"><strong>{{ number_format($totalCumulativeExpenditure, 2) }}</strong></td>
                        <td class="net-allocation-cell"><strong>{{ number_format($totalNetAllocation, 2) }}</strong></td>
                        <td class="balance-cell {{ $totalBalance >= 0 ? 'positive-balance' : 'negative-balance' }}">
                            <strong>{{ number_format($totalBalance, 2) }}</strong>
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>

        <!-- Calculation Summary -->
        @if(request('month') && count($records) > 0)
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-calculator"></i> Calculation Summary
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Total Allocation:</strong> {{ number_format($totalAllocation, 2) }}
                            </div>
                            <div class="col-md-4">
                                <strong>+ Total FR66P:</strong> {{ number_format($totalFR66P, 2) }}
                            </div>
                            <div class="col-md-4">
                                <strong>- Total FR66M:</strong> {{ number_format($totalFR66M, 2) }}
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <strong>+ Total Supplementary:</strong> {{ number_format($totalSupplementary, 2) }}
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <h4>
                                    <strong>NET ALLOCATION = {{ number_format($totalAllocation, 2) }} + {{ number_format($totalFR66P, 2) }} - {{ number_format($totalFR66M, 2) }} + {{ number_format($totalSupplementary, 2) }} = <span class="text-primary">{{ number_format($totalNetAllocation, 2) }}</span></strong>
                                </h4>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <h4>
                                    <strong>BALANCE = NET ALLOCATION - CUMULATIVE EXPENDITURE = {{ number_format($totalNetAllocation, 2) }} - {{ number_format($totalCumulativeExpenditure, 2) }} = <span class="{{ $totalBalance >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($totalBalance, 2) }}</span></strong>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Record Count -->
        @if(count($records) > 0)
            <div class="mt-3 text-muted">
                <i class="fas fa-list"></i> Showing {{ $records->count() }} records
                @if(request('month'))
                    <span class="ms-3"><i class="fas fa-chart-line"></i> BALANCE = NET ALLOCATION - CUMULATIVE EXPENDITURE</span>
                    <span class="ms-3"><i class="fas fa-chart-line"></i> NET ALLOCATION = Allocation + ΣFR66P - ΣFR66M + ΣSupplementary (Cumulative from Month 1 to {{ request('month') }})</span>
                    <span class="ms-3"><i class="fas fa-chart-line"></i> CUMULATIVE EXPENDITURE = Σ (Debit + Other Dept Debit - Surcharges - Other Dept Surcharges) from Month 1 to {{ request('month') }}</span>
                @else
                    <span class="ms-3 text-warning"><i class="fas fa-exclamation-triangle"></i> Select Month to calculate all values</span>
                @endif
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>