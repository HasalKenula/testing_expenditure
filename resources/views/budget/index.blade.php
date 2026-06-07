

<!DOCTYPE html>
<html>
<head>
    <title>Budget Report System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
        }
        
        .header h2 {
            margin: 0;
        }
        
        .alert {
            padding: 12px 20px;
            margin: 20px;
            border-radius: 4px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .filter-section {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
        }
        
        .filter-group label {
            font-size: 12px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        
        .filter-group select, 
        .filter-group input {
            padding: 8px 12px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 2px rgba(102,126,234,0.1);
        }
        
        .filter-actions {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5a67d8;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .stats {
            background: #e9ecef;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #dee2e6;
        }
        
        .total-amount {
            font-size: 18px;
            font-weight: bold;
        }
        
        .total-amount span {
            color: #28a745;
            font-size: 24px;
        }
        
        .record-count {
            color: #6c757d;
        }
        
        .table-container {
            overflow-x: auto;
            padding: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        table th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            position: sticky;
            top: 0;
        }
        
        table td {
            padding: 10px 12px;
            border-bottom: 1px solid #dee2e6;
            font-size: 13px;
        }
        
        table tr:hover {
            background: #f8f9fa;
        }
        
        .pagination {
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        
        .pagination .page-item {
            margin: 0 5px;
        }
        
        .pagination .page-link {
            padding: 8px 12px;
            border: 1px solid #dee2e6;
            color: #667eea;
            text-decoration: none;
            border-radius: 4px;
        }
        
        .pagination .active .page-link {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .active-filters {
            padding: 10px 20px;
            background: #fff3cd;
            border-bottom: 1px solid #ffeeba;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        
        .filter-badge {
            background: #ffeeba;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .filter-badge .remove {
            cursor: pointer;
            color: #856404;
            font-weight: bold;
        }
        
        @media print {
            .filter-section, .stats, .btn, .pagination, .alert {
                display: none;
            }
            
            body {
                padding: 0;
                background: white;
            }
            
            table th {
                background: #ddd;
                color: black;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📊 Budget Report System</h2>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        
        <!-- Filter Section -->
        <div class="filter-section">
            <form action="{{ route('budget.index') }}" method="GET" class="filter-form">
                <div class="filter-group">
                    <label>HEAD</label>
                    <select name="head">
                        <option value="">All Heads</option>
                        @foreach($heads as $head)
                            <option value="{{ $head }}" {{ request('head') == $head ? 'selected' : '' }}>
                                {{ $head }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="filter-group">
                    <label>PROGRAM</label>
                    <select name="program">
                        <option value="">All Programs</option>
                        @foreach($programs as $program)
                            <option value="{{ $program }}" {{ request('program') == $program ? 'selected' : '' }}>
                                {{ $program }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="filter-group">
                    <label>PROJECT</label>
                    <select name="project">
                        <option value="">All Projects</option>
                        @foreach($projects as $project)
                            <option value="{{ $project }}" {{ request('project') == $project ? 'selected' : '' }}>
                                {{ $project }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="filter-group">
                    <label>OBJECT</label>
                    <select name="object">
                        <option value="">All Objects</option>
                        @foreach($objects as $object)
                            <option value="{{ $object }}" {{ request('object') == $object ? 'selected' : '' }}>
                                {{ $object }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="filter-group">
                    <label>OBJECT NAME</label>
                    <input type="text" name="objname" placeholder="Search by name..." value="{{ request('objname') }}">
                </div>
                
                <div class="filter-group">
                    <label>MIN AMOUNT</label>
                    <input type="number" name="min_amount" step="0.01" placeholder="Min" value="{{ request('min_amount') }}">
                </div>
                
                <div class="filter-group">
                    <label>MAX AMOUNT</label>
                    <input type="number" name="max_amount" step="0.01" placeholder="Max" value="{{ request('max_amount') }}">
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">🔍 Apply Filters</button>
                    <a href="{{ route('budget.clear') }}" class="btn btn-secondary">🗑️ Clear All</a>
                </div>
            </form>
        </div>
        
        <!-- Upload Section -->
        <div style="padding: 20px; background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
            <form action="{{ route('budget.upload') }}" method="POST" enctype="multipart/form-data" style="display: flex; gap: 10px; align-items: center;">
                @csrf
                <input type="file" name="file" required accept=".xlsx,.xls,.csv" style="flex: 1;">
                <button type="submit" class="btn btn-success">📤 Upload Excel</button>
                <a href="{{ route('budget.pdf') }}?{{ http_build_query(request()->all()) }}" class="btn btn-primary">📄 Download PDF</a>
            </form>
        </div>
        
        <!-- Statistics -->
        <div class="stats">
            <div class="total-amount">
                Total Amount: <span>Rs. {{ number_format($total_amount, 2) }}</span>
            </div>
            <div class="record-count">
                Records Found: {{ $records->total() }}
            </div>
        </div>
        
        <!-- Active Filters -->
        @if(request('head') || request('program') || request('project') || request('object') || request('objname') || request('min_amount') || request('max_amount'))
        <div class="active-filters">
            <strong>Active Filters:</strong>
            @if(request('head'))
                <span class="filter-badge">Head: {{ request('head') }} <a href="#" onclick="removeFilter('head')" class="remove">✕</a></span>
            @endif
            @if(request('program'))
                <span class="filter-badge">Program: {{ request('program') }} <a href="#" onclick="removeFilter('program')" class="remove">✕</a></span>
            @endif
            @if(request('project'))
                <span class="filter-badge">Project: {{ request('project') }} <a href="#" onclick="removeFilter('project')" class="remove">✕</a></span>
            @endif
            @if(request('object'))
                <span class="filter-badge">Object: {{ request('object') }} <a href="#" onclick="removeFilter('object')" class="remove">✕</a></span>
            @endif
            @if(request('objname'))
                <span class="filter-badge">Name: {{ request('objname') }} <a href="#" onclick="removeFilter('objname')" class="remove">✕</a></span>
            @endif
            @if(request('min_amount'))
                <span class="filter-badge">Min: Rs. {{ number_format(request('min_amount'), 2) }} <a href="#" onclick="removeFilter('min_amount')" class="remove">✕</a></span>
            @endif
            @if(request('max_amount'))
                <span class="filter-badge">Max: Rs. {{ number_format(request('max_amount'), 2) }} <a href="#" onclick="removeFilter('max_amount')" class="remove">✕</a></span>
            @endif
        </div>
        @endif
        
        <!-- Data Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>HEAD</th>
                        <th>PROGRAM</th>
                        <th>PROJECT</th>
                        <th>SUBPROJ</th>
                        <th>OBJECT</th>
                        <th>OBJ DETAIL</th>
                        <th>FUNDING</th>
                        <th>OBJECT NAME</th>
                        <th>AMOUNT (Rs.)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $r)
                    <tr>
                        <td>{{ $r->head ?? '-' }}</td>
                        <td>{{ $r->program ?? '-' }}</td>
                        <td>{{ $r->project ?? '-' }}</td>
                        <td>{{ $r->subproj ?? '-' }}</td>
                        <td>{{ $r->object ?? '-' }}</td>
                        <td>{{ $r->obj_detail ?? '-' }}</td>
                        <td>{{ $r->funding ?? '-' }}</td>
                        <td>{{ $r->objname ?? '-' }}</td>
                        <td style="text-align: right; font-weight: bold;">
                            {{ number_format($r->amount, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px;">
                            No records found. Please upload an Excel file.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($records->hasPages())
        <div class="pagination">
            {{ $records->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
    
    <script>
        function removeFilter(filterName) {
            const url = new URL(window.location.href);
            url.searchParams.delete(filterName);
            window.location.href = url.toString();
        }
    </script>
</body>
</html>