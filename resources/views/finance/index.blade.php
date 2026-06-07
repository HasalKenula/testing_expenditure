<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Records Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .table-responsive {
            max-height: 600px;
            overflow-y: auto;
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
        .btn-action {
            margin: 2px;
        }
        .table th {
            background-color: #343a40;
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .card-header {
            background-color: #007bff;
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
        .pagination {
            margin-top: 20px;
        }
        .select-all {
            cursor: pointer;
        }
        .badge-dr {
            background-color: #dc3545;
        }
        .badge-cr {
            background-color: #28a745;
        }
    </style>
</head>
<body>
    <div class="container-fluid mt-4">
        <h1 class="mb-4">
            <i class="fas fa-chart-line"></i> Finance Records Management System
        </h1>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Upload Form -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-upload"></i> Upload Finance File
            </div>
            <div class="card-body">
                <form action="{{ route('finance.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                            <small class="text-muted">Supported formats: .xlsx, .xls, .csv</small>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-cloud-upload-alt"></i> Upload & Import
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Totals Section -->
        <div class="totals-section">
            <div class="row">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h5><i class="fas fa-database"></i> Total Records</h5>
                            <h3>{{ number_format($totalRecords) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h5><i class="fas fa-money-bill-wave"></i> Total Cash</h5>
                            <h3>{{ number_format($totalCash, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h5><i class="fas fa-exchange-alt"></i> Total XE</h5>
                            <h3>{{ number_format($totalXe, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h5><i class="fas fa-calculator"></i> Cash + XE</h5>
                            <h3>{{ number_format($totalCashXe, 2) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="filters-section">
            <h5><i class="fas fa-filter"></i> Filter Records</h5>
            <form method="GET" action="{{ route('finance.index') }}" class="row g-3">
                <div class="col-md-2">
                    <label><i class="fas fa-tag"></i> Subject</label>
                    <input type="text" name="subject" class="form-control" value="{{ request('subject') }}" placeholder="Subject">
                </div>
                <div class="col-md-2">
                    <label><i class="fas fa-building"></i> Head</label>
                    <select name="head" class="form-control">
                        <option value="">All</option>
                        @foreach($heads as $head)
                            <option value="{{ $head }}" {{ request('head') == $head ? 'selected' : '' }}>{{ $head }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label><i class="fas fa-calendar"></i> Month</label>
                    <select name="month" class="form-control">
                        <option value="">All</option>
                        @foreach($months as $month)
                            <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>{{ $month }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label><i class="fas fa-code-branch"></i> Program</label>
                    <select name="program" class="form-control">
                        <option value="">All</option>
                        @foreach($programs as $program)
                            <option value="{{ $program }}" {{ request('program') == $program ? 'selected' : '' }}>{{ $program }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label><i class="fas fa-project-diagram"></i> Project</label>
                    <select name="project" class="form-control">
                        <option value="">All</option>
                        @foreach($projects as $project)
                            <option value="{{ $project }}" {{ request('project') == $project ? 'selected' : '' }}>{{ $project }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label><i class="fas fa-cube"></i> Object</label>
                    <select name="object" class="form-control">
                        <option value="">All</option>
                        @foreach($objects as $object)
                            <option value="{{ $object }}" {{ request('object') == $object ? 'selected' : '' }}>{{ $object }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label><i class="fas fa-chart-simple"></i> DR/CR</label>
                    <select name="dr_cr" class="form-control">
                        <option value="">All</option>
                        @foreach($drCrOptions as $option)
                            <option value="{{ $option }}" {{ request('dr_cr') == $option ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
                    <a href="{{ route('finance.clear') }}" class="btn btn-secondary">
                        <i class="fas fa-eraser"></i> Clear Filters
                    </a>
                    <a href="{{ route('finance.pdf') }}?{{ http_build_query(request()->all()) }}" class="btn btn-danger" target="_blank">
                        <i class="fas fa-file-pdf"></i> Download PDF
                    </a>
                    <a href="{{ route('finance.export') }}?{{ http_build_query(request()->all()) }}" class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Export CSV
                    </a>
                </div>
            </form>
        </div>

        <!-- Bulk Delete Form -->
        <form id="bulkDeleteForm" action="{{ route('finance.bulk-delete') }}" method="POST">
            @csrf
            @method('DELETE')
            
            <!-- Records Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th width="50">
                                <input type="checkbox" id="selectAll" class="select-all">
                            </th>
                            <th>ID</th>
                            <th>S.No</th>
                            <th>Subject</th>
                            <th>Head</th>
                            <th>Month</th>
                            <th>DR/CR Code</th>
                            <th>Head Code</th>
                            <th>Program</th>
                            <th>Project</th>
                            <th>Sub Project</th>
                            <th>Object</th>
                            <th>Item</th>
                            <th>Funding</th>
                            <th>DR/CR</th>
                            <th>Cash+XE</th>
                            <th>Head Account</th>
                            <th>Imprest Acc No</th>
                            <th>Cash</th>
                            <th>XE</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $record)
                        <tr>
                            <td>
                                <input type="checkbox" name="ids[]" value="{{ $record->id }}" class="record-checkbox">
                            </td>
                            <td>{{ $record->id }}</td>
                            <td>{{ $record->s_no }}</td>
                            <td>{{ $record->subject }}</td>
                            <td>{{ $record->head }}</td>
                            <td>{{ $record->month }}</td>
                            <td>{{ $record->dr_cr_code }}</td>
                            <td>{{ $record->head_code }}</td>
                            <td>{{ $record->program }}</td>
                            <td>{{ $record->project }}</td>
                            <td>{{ $record->sub_project }}</td>
                            <td>{{ $record->object }}</td>
                            <td>{{ $record->item }}</td>
                            <td>{{ $record->funding }}</td>
                            <td>
                                @if($record->dr_cr == 'DR')
                                    <span class="badge bg-danger">DR</span>
                                @elseif($record->dr_cr == 'CR')
                                    <span class="badge bg-success">CR</span>
                                @else
                                    {{ $record->dr_cr }}
                                @endif
                            </td>
                            <td>{{ number_format($record->cash_xe, 2) }}</td>
                            <td>{{ $record->head_account }}</td>
                            <td>{{ $record->imprest_acc_no }}</td>
                            <td>{{ number_format($record->cash, 2) }}</td>
                            <td>{{ number_format($record->xe, 2) }}</td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm btn-action" onclick="deleteRecord({{ $record->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="21" class="text-center">
                                <i class="fas fa-database"></i> No records found
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($records->count() > 0)
            <div class="mt-3">
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete selected records?')">
                    <i class="fas fa-trash-alt"></i> Delete Selected
                </button>
            </div>
            @endif
        </form>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $records->appends(request()->query())->links() }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Select all checkboxes
        document.getElementById('selectAll')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.record-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Delete single record
        function deleteRecord(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/finance/' + id;
                form.innerHTML = '@csrf @method("DELETE")';
                document.body.appendChild(form);
                form.submit();
            }
        }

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