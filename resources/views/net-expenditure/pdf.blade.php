<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Net Allocation Report</title>
    <style>
        @page {
            size: A3 landscape;
            margin: 8mm;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Segoe UI', Arial, sans-serif;
            font-size: 8px;
            margin: 0;
            padding: 5px;
            background: white;
        }
        
        /* Header Section */
        .header {
            text-align: center;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 2px solid #333;
        }
        
        .header h1 {
            margin: 0;
            padding: 0;
            font-size: 18px;
            color: #2c3e50;
        }
        
        .header p {
            margin: 3px 0;
            font-size: 9px;
            color: #7f8c8d;
        }
        
        /* Report Info Section */
        .report-info {
            margin-bottom: 8px;
            padding: 6px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 3px;
        }
        
        .report-info table {
            width: 100%;
            border: none;
        }
        
        .report-info td {
            padding: 3px;
            border: none;
            font-size: 8px;
        }
        
        /* Filters Section */
        .filters-info {
            margin-bottom: 8px;
            padding: 6px;
            background: #e8f4f8;
            border: 1px solid #bee5eb;
            border-radius: 3px;
            font-size: 8px;
        }
        
        /* Totals Section */
        .totals-section {
            margin-bottom: 8px;
            padding: 6px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 5px;
            color: white;
        }
        
        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .totals-table td {
            padding: 4px;
            text-align: center;
            border-right: 1px solid rgba(255,255,255,0.3);
            font-size: 8px;
        }
        
        .totals-table td:last-child {
            border-right: none;
        }
        
        .totals-table .label {
            font-weight: bold;
            margin-bottom: 3px;
            font-size: 8px;
        }
        
        .totals-table .value {
            font-size: 11px;
            font-weight: bold;
        }
        
        /* Table Styles */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 7px;
        }
        
        .data-table th {
            background-color: #2c3e50;
            color: white;
            padding: 5px 3px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #1a252f;
            font-size: 7px;
        }
        
        .data-table td {
            padding: 4px 3px;
            text-align: center;
            border: 1px solid #ddd;
            vertical-align: middle;
            font-size: 7px;
        }
        
        .data-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .data-table tbody tr:hover {
            background-color: #f5f5f5;
        }
        
        /* Color Classes */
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
        
        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 7px;
            color: #7f8c8d;
            padding: 5px;
            border-top: 1px solid #ddd;
            background: white;
        }
        
        .page-number:before {
            content: "Page " counter(page);
        }
        
        /* Summary Section */
        .summary {
            margin-top: 8px;
            padding: 6px;
            background: #ecf0f1;
            border-radius: 3px;
            font-size: 8px;
        }
        
        .summary table {
            width: 100%;
            border: none;
        }
        
        .summary td {
            padding: 3px;
            border: none;
        }
        
        /* Print Optimizations */
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            
            .data-table th {
                background-color: #2c3e50 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .totals-section {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .allocation-cell, .net-allocation-cell, .fr66p-cell, .fr66m-cell,
            .supplementary-cell, .debit-cell, .other-dept-cell, .surcharges-cell,
            .other-dept-surcharges-cell, .net-expenditure-cell, .cumulative-expenditure-cell,
            .balance-cell {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
        
        /* Column Widths */
        .col-sno { width: 25px; }
        .col-object-code { width: 50px; }
        .col-object-name { width: 80px; }
        .col-sub-project { width: 50px; }
        .col-allocation { width: 70px; }
        .col-fr66p { width: 60px; }
        .col-fr66m { width: 60px; }
        .col-supplementary { width: 70px; }
        .col-debit { width: 60px; }
        .col-other-debit { width: 70px; }
        .col-surcharges { width: 60px; }
        .col-other-surcharges { width: 70px; }
        .col-net-expenditure { width: 70px; }
        .col-cumulative { width: 80px; }
        .col-net-allocation { width: 80px; }
        .col-balance { width: 70px; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>NET ALLOCATION REPORT</h1>
        <p>Generated on: {{ date('F d, Y - h:i:s A') }}</p>
        <p>Report ID: NET-ALLOC-{{ date('YmdHis') }}</p>
    </div>

    <!-- Report Information -->
    <div class="report-info">
        <table>
            <tr>
                <td width="20%"><strong>Total Records:</strong> {{ number_format($records->count()) }}</td>
                <td width="20%"><strong>Generated By:</strong> System</td>
                <td width="20%"><strong>Report Type:</strong> Financial Statement</td>
                <td width="20%"><strong>Currency:</strong> PKR</td>
                <td width="20%"><strong>As On:</strong> {{ date('d-m-Y') }}</td>
            </tr>
        </table>
    </div>

    <!-- Filters Information -->
    <div class="filters-info">
        <strong>Selected Filters:</strong>
        @if(request('head')) Head: {{ request('head') }} | @endif
        @if(request('program')) Program: {{ request('program') }} | @endif
        @if(request('project')) Project: {{ request('project') }} | @endif
        @if(request('month')) Month: {{ request('month') }} | @endif
        @if(request('year')) Year: {{ request('year') }} @endif
        @if(!request('head') && !request('program') && !request('project') && !request('month') && !request('year'))
            No filters applied (showing all data)
        @endif
    </div>

    <!-- Totals Section -->
    <div class="totals-section">
        <table class="totals-table">
            <tr>
                <td width="12%">
                    <div class="label">Total Allocation</div>
                    <div class="value">{{ number_format($totalAllocation, 2) }}</div>
                </td>
                @if(request('month'))
                <td width="12%">
                    <div class="label">Total FR66P</div>
                    <div class="value">{{ number_format($totalFR66P, 2) }}</div>
                </td>
                <td width="12%">
                    <div class="label">Total FR66M</div>
                    <div class="value">{{ number_format($totalFR66M, 2) }}</div>
                </td>
                <td width="12%">
                    <div class="label">Total Supplementary</div>
                    <div class="value">{{ number_format($totalSupplementary, 2) }}</div>
                </td>
                <td width="12%">
                    <div class="label">Total Debit</div>
                    <div class="value">{{ number_format($totalDebit, 2) }}</div>
                </td>
                <td width="12%">
                    <div class="label">Other Dept Debit</div>
                    <div class="value">{{ number_format($totalOtherDeptDebit, 2) }}</div>
                </td>
                <td width="12%">
                    <div class="label">Total Surcharges</div>
                    <div class="value">{{ number_format($totalSurcharges, 2) }}</div>
                </td>
                <td width="16%">
                    <div class="label">Net Allocation</div>
                    <div class="value">{{ number_format($totalNetAllocation, 2) }}</div>
                </td>
                @else
                <td width="100%">
                    <div class="label">Total Budget Allocation</div>
                    <div class="value">{{ number_format($totalAllocation, 2) }}</div>
                </td>
                @endif
            </tr>
            @if(request('month'))
            <tr>
                <td colspan="4"></td>
                <td width="12%">
                    <div class="label">Net Expenditure</div>
                    <div class="value">{{ number_format($totalNetExpenditure, 2) }}</div>
                </td>
                <td width="12%">
                    <div class="label">Cumulative Exp</div>
                    <div class="value">{{ number_format($totalCumulativeExpenditure, 2) }}</div>
                </td>
                <td width="12%">
                    <div class="label">Balance</div>
                    <div class="value {{ $totalBalance >= 0 ? 'positive-balance' : 'negative-balance' }}">
                        {{ number_format($totalBalance, 2) }}
                    </div>
                </td>
                <td width="16%"></td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th class="col-sno">#</th>
                <th class="col-object-code">Obj Code</th>
                <th class="col-object-name">Object Name</th>
                <th class="col-sub-project">Sub Proj</th>
                <th class="col-allocation">Allocation</th>
                @if(request('month'))
                <th class="col-fr66p">FR66P</th>
                <th class="col-fr66m">FR66M</th>
                <th class="col-supplementary">Supplementary</th>
                <th class="col-debit">Debit</th>
                <th class="col-other-debit">Other Dept Debit</th>
                <th class="col-surcharges">Surcharges</th>
                <th class="col-other-surcharges">Other Dept Surcharges</th>
                <th class="col-net-expenditure">Net Exp</th>
                <th class="col-cumulative">Cumulative Exp</th>
                <th class="col-net-allocation">Net Allocation</th>
                <th class="col-balance">Balance</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($records as $index => $record)
            <tr>
                <td class="col-sno">{{ $index + 1 }}</td>
                <td class="col-object-code"><strong>{{ $record->object }}</strong></td>
                <td class="col-object-name">{{ $record->objname ?? 'N/A' }}</td>
                <td class="col-sub-project">{{ $record->subproj ?? 'N/A' }}</td>
                <td class="col-allocation allocation-cell">{{ number_format($record->allocation, 2) }}</td>
                @if(request('month'))
                <td class="col-fr66p fr66p-cell">{{ number_format($record->fr66p ?? 0, 2) }}</td>
                <td class="col-fr66m fr66m-cell">{{ number_format($record->fr66m ?? 0, 2) }}</td>
                <td class="col-supplementary supplementary-cell">{{ number_format($record->supplementary ?? 0, 2) }}</td>
                <td class="col-debit debit-cell">{{ number_format($record->debit ?? 0, 2) }}</td>
                <td class="col-other-debit other-dept-cell">{{ number_format($record->other_dept_debit ?? 0, 2) }}</td>
                <td class="col-surcharges surcharges-cell">{{ number_format($record->surcharges ?? 0, 2) }}</td>
                <td class="col-other-surcharges other-dept-surcharges-cell">{{ number_format($record->other_dept_surcharges ?? 0, 2) }}</td>
                <td class="col-net-expenditure net-expenditure-cell">{{ number_format($record->net_expenditure ?? 0, 2) }}</td>
                <td class="col-cumulative cumulative-expenditure-cell">{{ number_format($record->cumulative_expenditure ?? 0, 2) }}</td>
                <td class="col-net-allocation net-allocation-cell">{{ number_format($record->net_allocation ?? $record->allocation, 2) }}</td>
                <td class="col-balance balance-cell {{ ($record->balance ?? 0) >= 0 ? 'positive-balance' : 'negative-balance' }}">
                    {{ number_format($record->balance ?? 0, 2) }}
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ request('month') ? 16 : 5 }}" style="text-align: center; padding: 20px;">
                    <strong>No records found matching the criteria</strong>
                </td>
            </tr>
            @endforelse
        </tbody>
        @if(count($records) > 0 && request('month'))
        <tfoot>
            <tr style="background-color: #f0f0f0; font-weight: bold;">
                <td colspan="4" style="text-align: right;">GRAND TOTAL:</td>
                <td class="allocation-cell">{{ number_format($totalAllocation, 2) }}</td>
                <td class="fr66p-cell">{{ number_format($totalFR66P, 2) }}</td>
                <td class="fr66m-cell">{{ number_format($totalFR66M, 2) }}</td>
                <td class="supplementary-cell">{{ number_format($totalSupplementary, 2) }}</td>
                <td class="debit-cell">{{ number_format($totalDebit, 2) }}</td>
                <td class="other-dept-cell">{{ number_format($totalOtherDeptDebit, 2) }}</td>
                <td class="surcharges-cell">{{ number_format($totalSurcharges, 2) }}</td>
                <td class="other-dept-surcharges-cell">{{ number_format($totalOtherDeptSurcharges, 2) }}</td>
                <td class="net-expenditure-cell">{{ number_format($totalNetExpenditure, 2) }}</td>
                <td class="cumulative-expenditure-cell">{{ number_format($totalCumulativeExpenditure, 2) }}</td>
                <td class="net-allocation-cell">{{ number_format($totalNetAllocation, 2) }}</td>
                <td class="balance-cell {{ $totalBalance >= 0 ? 'positive-balance' : 'negative-balance' }}">
                    {{ number_format($totalBalance, 2) }}
                </td>
            </tr>
        </tfoot>
        @endif
    </table>

    <!-- Calculation Summary -->
    @if(request('month') && count($records) > 0)
    <div class="summary">
        <table>
            <tr>
                <td width="33%"><strong>Net Allocation Formula:</strong></td>
                <td width="33%"><strong>Balance Formula:</strong></td>
                <td width="33%"><strong>Report Summary:</strong></td>
            </tr>
            <tr>
                <td>Allocation + FR66P - FR66M + Supplementary</td>
                <td>Net Allocation - Cumulative Expenditure</td>
                <td>Month 1 to {{ request('month') }} (Cumulative)</td>
            </tr>
        </table>
        <hr style="margin: 5px 0;">
        <table>
            <tr>
                <td width="25%"><strong>Net Allocation:</strong> {{ number_format($totalNetAllocation, 2) }}</td>
                <td width="25%"><strong>Cumulative Expenditure:</strong> {{ number_format($totalCumulativeExpenditure, 2) }}</td>
                <td width="25%"><strong>Balance:</strong> {{ number_format($totalBalance, 2) }}</td>
                <td width="25%"><strong>Total Records:</strong> {{ $records->count() }}</td>
            </tr>
        </table>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <table width="100%" style="border: none;">
            <tr>
                <td align="left">Generated by: Net Allocation System</td>
                <td align="center"><span class="page-number"></span></td>
                <td align="right">Confidential Document - {{ date('Y-m-d H:i:s') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>