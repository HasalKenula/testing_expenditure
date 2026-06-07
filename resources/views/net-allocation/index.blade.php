{{-- <!DOCTYPE html>
<html>
<head>
    <title>Net Allocation Report | Budget + Supplementary</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(145deg, #eef2ff 0%, #e0e9f5 100%);
            padding: 20px;
        }

        .container {
            max-width: 1600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header p {
            margin-top: 8px;
            opacity: 0.9;
            font-size: 14px;
        }

        /* Formula Card */
        .formula-card {
            background: linear-gradient(135deg, #fef9e6, #fff4e0);
            margin: 20px 30px;
            padding: 15px 20px;
            border-radius: 12px;
            border-left: 5px solid #f97316;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }

        .formula {
            font-family: monospace;
            font-size: 14px;
            font-weight: 600;
            color: #c2410c;
        }

        .note {
            font-size: 12px;
            color: #854d0e;
        }

        /* Stats Bar */
        .stats-bar {
            background: #f8fafc;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }

        .total-net {
            background: linear-gradient(135deg, #1e2f6e, #2a3f9e);
            padding: 10px 20px;
            border-radius: 40px;
            color: white;
            font-weight: bold;
        }

        .total-net span {
            font-size: 20px;
            margin-left: 8px;
        }

        .record-count {
            background: #eef2ff;
            padding: 8px 18px;
            border-radius: 40px;
            font-weight: 600;
            color: #1e40af;
        }

        /* Filter Section */
        .filter-section {
            padding: 20px 30px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: flex-end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #4b5565;
            letter-spacing: 0.5px;
        }

        .filter-group select,
        .filter-group input {
            padding: 8px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 13px;
            min-width: 150px;
            background: white;
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: #f97316;
        }

        .btn {
            padding: 8px 20px;
            border-radius: 40px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 13px;
        }

        .btn-primary {
            background: linear-gradient(100deg, #f97316, #ea580c);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto;
            padding: 20px 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        table th {
            background: linear-gradient(110deg, #1e2f6e, #142050);
            color: white;
            padding: 14px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        table td {
            padding: 12px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #1e293b;
        }

        table tr:hover td {
            background: #fef9f2;
        }

        .amount-cell {
            text-align: right;
            font-weight: 600;
            font-family: monospace;
        }

        .net-positive {
            background: #e6f9ed;
            color: #0f5e3a;
            font-weight: 800;
        }

        .net-negative {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty-row td {
            text-align: center;
            padding: 50px !important;
            color: #6c757d;
            font-style: italic;
        }

        .pagination {
            padding: 20px 30px;
            display: flex;
            justify-content: center;
        }

        .pagination nav {
            display: flex;
            gap: 5px;
        }

        .pagination .page-item {
            list-style: none;
        }

        .pagination .page-link {
            padding: 8px 12px;
            border: 1px solid #dee2e6;
            color: #667eea;
            text-decoration: none;
            border-radius: 6px;
        }

        .pagination .active .page-link {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .active-filters {
            padding: 10px 30px;
            background: #fff3cd;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            font-size: 12px;
        }

        .filter-badge {
            background: #ffeeba;
            padding: 5px 12px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .filter-badge .remove {
            cursor: pointer;
            color: #856404;
            font-weight: bold;
        }

        .print-btn {
            background: #667eea;
            color: white;
            border: none;
        }

        @media print {
            .filter-section, .stats-bar .btn, .formula-card, .active-filters, .pagination {
                display: none;
            }
            body {
                background: white;
                padding: 0;
            }
            table th {
                background: #ddd;
                color: black;
            }
        }

        @media (max-width: 768px) {
            .filter-form {
                flex-direction: column;
            }
            .filter-group select,
            .filter-group input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                📊 Net Allocation Report
                <span style="font-size: 14px; background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px;">Budget + Supplementary</span>
            </h1>
            <p>Consolidated view with unique matching by HEAD, PROGRAM, PROJECT, SUBPROJ, OBJECT</p>
        </div>

        <!-- Formula Card -->
        <div class="formula-card">
            <div class="formula">
                🧮 <strong>NET ALLOCATION</strong> = Budget.AMOUNT + (Supplementary.FR66P - Supplementary.FR66M) + Supplementary.Supplementary_Amount
            </div>
            <div class="note">
                ⚡ Supplementary records matched using HEAD + PROGRAM + PROJECT + SUBPROJ + OBJECT
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <form action="{{ route('netallocation.index') }}" method="GET" class="filter-form">
                <div class="filter-group">
                    <label>HEAD</label>
                    <select name="head">
                        <option value="">All Heads</option>
                        @foreach($heads as $head)
                            <option value="{{ $head }}" {{ request('head') == $head ? 'selected' : '' }}>{{ $head }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>PROGRAM</label>
                    <select name="program">
                        <option value="">All Programs</option>
                        @foreach($programs as $program)
                            <option value="{{ $program }}" {{ request('program') == $program ? 'selected' : '' }}>{{ $program }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>PROJECT</label>
                    <select name="project">
                        <option value="">All Projects</option>
                        @foreach($projects as $project)
                            <option value="{{ $project }}" {{ request('project') == $project ? 'selected' : '' }}>{{ $project }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>OBJECT</label>
                    <select name="object">
                        <option value="">All Objects</option>
                        @foreach($objects as $object)
                            <option value="{{ $object }}" {{ request('object') == $object ? 'selected' : '' }}>{{ $object }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>FUNDING</label>
                    <input type="text" name="funding" placeholder="Search funding..." value="{{ request('funding') }}">
                </div>

                <div class="filter-group">
                    <button type="submit" class="btn btn-primary">🔍 Apply Filters</button>
                    <a href="{{ route('netallocation.index') }}" class="btn btn-secondary">🗑️ Clear All</a>
                </div>
            </form>
        </div>

        <!-- Active Filters -->
        @if(request('head') || request('program') || request('project') || request('object') || request('funding'))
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
            @if(request('funding'))
                <span class="filter-badge">Funding: {{ request('funding') }} <a href="#" onclick="removeFilter('funding')" class="remove">✕</a></span>
            @endif
        </div>
        @endif

        <!-- Stats Bar -->
        <div class="stats-bar">
            <div class="total-net">
                💰 TOTAL NET ALLOCATION: <span>Rs. {{ number_format($totalNetAllocation, 2) }}</span>
            </div>
            <div class="record-count">
                📋 Records: {{ $records->total() }}
            </div>
            <div>
                <button onclick="window.print()" class="btn print-btn" style="background:#667eea;">🖨️ Print Report</button>
            </div>
        </div>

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
                        <th>FUNDING</th>
                        <th>Allocation (Budget)</th>
                        <th>FR66P</th>
                        <th>FR66M</th>
                        <th>Supplementary</th>
                        <th>NET ALLOCATION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $row)
                    <tr>
                        <td><strong>{{ $row->head ?? '-' }}</strong></td>
                        <td>{{ $row->program ?? '-' }}</td>
                        <td>{{ $row->project ?? '-' }}</td>
                        <td>{{ $row->subproj ?? '-' }}</td>
                        <td>{{ $row->object ?? '-' }}</td>
                        <td>{{ $row->funding ?? '-' }}</td>
                        <td class="amount-cell">Rs. {{ number_format($row->allocation ?? 0, 2) }}</td>
                        <td class="amount-cell">Rs. {{ number_format($row->fr66p ?? 0, 2) }}</td>
                        <td class="amount-cell">Rs. {{ number_format($row->fr66m ?? 0, 2) }}</td>
                        <td class="amount-cell">Rs. {{ number_format($row->supplementary ?? 0, 2) }}</td>
                        <td class="amount-cell {{ ($row->net_allocation ?? 0) >= 0 ? 'net-positive' : 'net-negative' }}" style="font-weight:800;">
                            Rs. {{ number_format($row->net_allocation ?? 0, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr class="empty-row">
                        <td colspan="11">
                            📭 No allocation records found. Please ensure Budget records exist.
                            <br><small>Note: Supplementary records are optional and matched using HEAD, PROGRAM, PROJECT, SUBPROJ, OBJECT.</small>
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

        <!-- Footer Note -->
        <div style="padding: 15px 30px; font-size: 11px; color: #6c757d; border-top: 1px solid #edf2f7; text-align: center;">
            ⚡ Supplementary records are uniquely matched by HEAD + PROGRAM + PROJECT + SUBPROJ + OBJECT combination
        </div>
    </div>

    <script>
        function removeFilter(filterName) {
            const url = new URL(window.location.href);
            url.searchParams.delete(filterName);
            window.location.href = url.toString();
        }
    </script>
</body>
</html> --}}


<!DOCTYPE html>
<html>
<head>
    <title>Net Allocation Report | Budget + Supplementary</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(145deg, #eef2ff 0%, #e0e9f5 100%);
            padding: 20px;
        }

        .container {
            max-width: 1600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header p {
            margin-top: 8px;
            opacity: 0.9;
            font-size: 14px;
        }

        /* Formula Card */
        .formula-card {
            background: linear-gradient(135deg, #fef9e6, #fff4e0);
            margin: 20px 30px;
            padding: 15px 20px;
            border-radius: 12px;
            border-left: 5px solid #f97316;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }

        .formula {
            font-family: monospace;
            font-size: 14px;
            font-weight: 600;
            color: #c2410c;
        }

        .note {
            font-size: 12px;
            color: #854d0e;
        }

        /* Stats Bar */
        .stats-bar {
            background: #f8fafc;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }

        .total-net {
            background: linear-gradient(135deg, #1e2f6e, #2a3f9e);
            padding: 10px 20px;
            border-radius: 40px;
            color: white;
            font-weight: bold;
        }

        .total-net span {
            font-size: 20px;
            margin-left: 8px;
        }

        .record-count {
            background: #eef2ff;
            padding: 8px 18px;
            border-radius: 40px;
            font-weight: 600;
            color: #1e40af;
        }

        /* Filter Section */
        .filter-section {
            padding: 20px 30px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: flex-end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #4b5565;
            letter-spacing: 0.5px;
        }

        .filter-group select,
        .filter-group input {
            padding: 8px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 13px;
            min-width: 150px;
            background: white;
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: #f97316;
        }

        .btn {
            padding: 8px 20px;
            border-radius: 40px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 13px;
        }

        .btn-primary {
            background: linear-gradient(100deg, #f97316, #ea580c);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto;
            padding: 20px 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        table th {
            background: linear-gradient(110deg, #1e2f6e, #142050);
            color: white;
            padding: 14px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        table td {
            padding: 12px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #1e293b;
        }

        table tr:hover td {
            background: #fef9f2;
        }

        .amount-cell {
            text-align: right;
            font-weight: 600;
            font-family: monospace;
        }

        .net-positive {
            background: #e6f9ed;
            color: #0f5e3a;
            font-weight: 800;
        }

        .net-negative {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty-row td {
            text-align: center;
            padding: 50px !important;
            color: #6c757d;
            font-style: italic;
        }

        .pagination {
            padding: 20px 30px;
            display: flex;
            justify-content: center;
        }

        .pagination nav {
            display: flex;
            gap: 5px;
        }

        .pagination .page-item {
            list-style: none;
        }

        .pagination .page-link {
            padding: 8px 12px;
            border: 1px solid #dee2e6;
            color: #667eea;
            text-decoration: none;
            border-radius: 6px;
        }

        .pagination .active .page-link {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .active-filters {
            padding: 10px 30px;
            background: #fff3cd;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            font-size: 12px;
        }

        .filter-badge {
            background: #ffeeba;
            padding: 5px 12px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .filter-badge .remove {
            cursor: pointer;
            color: #856404;
            font-weight: bold;
        }

        .print-btn {
            background: #667eea;
            color: white;
            border: none;
        }

        .aggregate-note {
            background: #e0f2fe;
            padding: 10px 20px;
            margin: 0 30px 20px 30px;
            border-radius: 8px;
            font-size: 12px;
            color: #0369a1;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media print {
            .filter-section, .stats-bar .btn, .formula-card, .active-filters, .pagination, .aggregate-note {
                display: none;
            }
            body {
                background: white;
                padding: 0;
            }
            table th {
                background: #ddd;
                color: black;
            }
        }

        @media (max-width: 768px) {
            .filter-form {
                flex-direction: column;
            }
            .filter-group select,
            .filter-group input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                📊 Net Allocation Report
                <span style="font-size: 14px; background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px;">Budget + Supplementary</span>
            </h1>
            <p>Consolidated view with unique matching by HEAD, PROGRAM, PROJECT, SUBPROJ, OBJECT</p>
        </div>

        <!-- Formula Card -->
        <div class="formula-card">
            <div class="formula">
                🧮 <strong>NET ALLOCATION</strong> = Budget.AMOUNT + (Σ Supplementary.FR66P - Σ Supplementary.FR66M) + Σ Supplementary.Supplementary_Amount
            </div>
            <div class="note">
                ⚡ All supplementary records with same HEAD, PROGRAM, PROJECT, SUBPROJ, OBJECT are AGGREGATED (summed)
            </div>
        </div>

        <!-- Aggregate Notice -->
        <div class="aggregate-note">
            📌 <strong>Note:</strong> Multiple supplementary records for the same combination are automatically summed together.
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <form action="{{ route('netallocation.index') }}" method="GET" class="filter-form">
                <div class="filter-group">
                    <label>HEAD</label>
                    <select name="head">
                        <option value="">All Heads</option>
                        @foreach($heads as $head)
                            <option value="{{ $head }}" {{ request('head') == $head ? 'selected' : '' }}>{{ $head }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>PROGRAM</label>
                    <select name="program">
                        <option value="">All Programs</option>
                        @foreach($programs as $program)
                            <option value="{{ $program }}" {{ request('program') == $program ? 'selected' : '' }}>{{ $program }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>PROJECT</label>
                    <select name="project">
                        <option value="">All Projects</option>
                        @foreach($projects as $project)
                            <option value="{{ $project }}" {{ request('project') == $project ? 'selected' : '' }}>{{ $project }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>OBJECT</label>
                    <select name="object">
                        <option value="">All Objects</option>
                        @foreach($objects as $object)
                            <option value="{{ $object }}" {{ request('object') == $object ? 'selected' : '' }}>{{ $object }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>FUNDING</label>
                    <input type="text" name="funding" placeholder="Search funding..." value="{{ request('funding') }}">
                </div>

                <div class="filter-group">
                    <button type="submit" class="btn btn-primary">🔍 Apply Filters</button>
                    <a href="{{ route('netallocation.index') }}" class="btn btn-secondary">🗑️ Clear All</a>
                </div>
            </form>
        </div>

        <!-- Active Filters -->
        @if(request('head') || request('program') || request('project') || request('object') || request('funding'))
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
            @if(request('funding'))
                <span class="filter-badge">Funding: {{ request('funding') }} <a href="#" onclick="removeFilter('funding')" class="remove">✕</a></span>
            @endif
        </div>
        @endif

        <!-- Stats Bar -->
        <div class="stats-bar">
            <div class="total-net">
                💰 TOTAL NET ALLOCATION: <span>Rs. {{ number_format($totalNet, 2) }}</span>
            </div>
            <div class="record-count">
                📋 Records: {{ $paginated->total() }}
            </div>
            <div>
                <button onclick="window.print()" class="btn print-btn" style="background:#667eea;">🖨️ Print Report</button>
            </div>
        </div>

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
                        <th>FUNDING</th>
                        <th>Allocation (Budget)</th>
                        <th>FR66P (Total)</th>
                        <th>FR66M (Total)</th>
                        <th>Supplementary (Total)</th>
                        <th>NET ALLOCATION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paginated as $row)
                    <tr>
                        <td><strong>{{ $row->head ?? '-' }}</strong></td>
                        <td>{{ $row->program ?? '-' }}</td>
                        <td>{{ $row->project ?? '-' }}</td>
                        <td>{{ $row->subproj ?? '-' }}</td>
                        <td>{{ $row->object ?? '-' }}</td>
                        <td>{{ $row->funding ?? '-' }}</td>
                        <td class="amount-cell">Rs. {{ number_format($row->allocation ?? 0, 2) }}</td>
                        <td class="amount-cell">Rs. {{ number_format($row->fr66p ?? 0, 2) }}</td>
                        <td class="amount-cell">Rs. {{ number_format($row->fr66m ?? 0, 2) }}</td>
                        <td class="amount-cell">Rs. {{ number_format($row->supplementary ?? 0, 2) }}</td>
                        <td class="amount-cell {{ ($row->net_allocation ?? 0) >= 0 ? 'net-positive' : 'net-negative' }}" style="font-weight:800;">
                            Rs. {{ number_format($row->net_allocation ?? 0, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr class="empty-row">
                        <td colspan="11">
                            📭 No allocation records found. Please ensure Budget records exist.
                            <br><small>Note: Supplementary records are optional and aggregated by HEAD, PROGRAM, PROJECT, SUBPROJ, OBJECT.</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($paginated->hasPages())
        <div class="pagination">
            {{ $paginated->appends(request()->query())->links() }}
        </div>
        @endif

        <!-- Footer Note -->
        <div style="padding: 15px 30px; font-size: 11px; color: #6c757d; border-top: 1px solid #edf2f7; text-align: center;">
            ⚡ Supplementary records are AGGREGATED (summed) by HEAD + PROGRAM + PROJECT + SUBPROJ + OBJECT combination
        </div>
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