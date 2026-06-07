<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Report - {{ date('Y-m-d') }}</title>
    <style>
        /* A3 Landscape Settings */
        @page {
            size: A3 landscape;
            margin: 10mm;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Segoe UI', Arial, sans-serif;
            font-size: 9px;
            margin: 0;
            padding: 10px;
            background: white;
        }
        
        /* Header Section */
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 3px solid #333;
        }
        
        .header h1 {
            margin: 0;
            padding: 0;
            font-size: 24px;
            color: #2c3e50;
        }
        
        .header p {
            margin: 5px 0;
            font-size: 11px;
            color: #7f8c8d;
        }
        
        /* Report Info Section */
        .report-info {
            margin-bottom: 15px;
            padding: 10px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        
        .report-info table {
            width: 100%;
            border: none;
        }
        
        .report-info td {
            padding: 5px;
            border: none;
            font-size: 10px;
        }
        
        /* Totals Section */
        .totals-section {
            margin-bottom: 15px;
            padding: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
            color: white;
        }
        
        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .totals-table td {
            padding: 8px;
            text-align: center;
            border-right: 1px solid rgba(255,255,255,0.3);
            font-size: 11px;
        }
        
        .totals-table td:last-child {
            border-right: none;
        }
        
        .totals-table .label {
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 12px;
        }
        
        .totals-table .value {
            font-size: 16px;
            font-weight: bold;
        }
        
        /* Table Styles */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 8px;
        }
        
        .data-table th {
            background-color: #34495e;
            color: white;
            padding: 8px 4px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #2c3e50;
            font-size: 8px;
        }
        
        .data-table td {
            padding: 6px 4px;
            text-align: center;
            border: 1px solid #ddd;
            vertical-align: middle;
        }
        
        .data-table tbody tr:hover {
            background-color: #f5f5f5;
        }
        
        .data-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        /* DR/CR Badge */
        .badge-dr {
            background-color: #e74c3c;
            color: white;
            padding: 3px 6px;
            border-radius: 3px;
            font-weight: bold;
            display: inline-block;
            font-size: 7px;
        }
        
        .badge-cr {
            background-color: #27ae60;
            color: white;
            padding: 3px 6px;
            border-radius: 3px;
            font-weight: bold;
            display: inline-block;
            font-size: 7px;
        }
        
        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #7f8c8d;
            padding: 10px;
            border-top: 1px solid #ddd;
            background: white;
        }
        
        /* Page Number */
        .page-number:before {
            content: "Page " counter(page);
        }
        
        /* Summary Section */
        .summary {
            margin-top: 15px;
            padding: 8px;
            background: #ecf0f1;
            border-radius: 5px;
            font-size: 9px;
        }
        
        .summary table {
            width: 100%;
            border: none;
        }
        
        .summary td {
            padding: 5px;
            border: none;
        }
        
        /* Print Optimizations */
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            
            .no-print {
                display: none;
            }
            
            .data-table th {
                background-color: #34495e !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .totals-section {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .badge-dr, .badge-cr {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
        
        /* Column Widths */
        .col-check { width: 20px; }
        .col-id { width: 35px; }
        .col-sno { width: 35px; }
        .col-subject { width: 40px; }
        .col-head { width: 40px; }
        .col-month { width: 35px; }
        .col-dr-cr-code { width: 50px; }
        .col-head-code { width: 50px; }
        .col-program { width: 40px; }
        .col-project { width: 45px; }
        .col-sub-project { width: 50px; }
        .col-object { width: 50px; }
        .col-item { width: 40px; }
        .col-funding { width: 40px; }
        .col-dr-cr { width: 40px; }
        .col-cash-xe { width: 70px; }
        .col-head-account { width: 50px; }
        .col-imprest { width: 50px; }
        .col-cash { width: 70px; }
        .col-xe { width: 70px; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Finance Management Report</h1>
        <p>Generated on: {{ date('F d, Y - h:i:s A') }}</p>
        <p>Report ID: FIN-{{ date('YmdHis') }}</p>
    </div>

    <!-- Report Information -->
    <div class="report-info">
        <table>
            <tr>
                <td width="25%"><strong>Total Records:</strong> {{ number_format($totalRecords) }}</td>
                <td width="25%"><strong>Generated By:</strong> System</td>
                <td width="25%"><strong>Report Type:</strong> Financial Statement</td>
                <td width="25%"><strong>Currency:</strong> PKR</td>
            </tr>
        </table>
    </div>

    <!-- Totals Section -->
    <div class="totals-section">
        <table class="totals-table">
            <tr>
                <td width="25%">
                    <div class="label">💰 Total Cash</div>
                    <div class="value">{{ number_format($totalCash, 2) }}</div>
                </td>
                <td width="25%">
                    <div class="label">💱 Total XE</div>
                    <div class="value">{{ number_format($totalXe, 2) }}</div>
                </td>
                <td width="25%">
                    <div class="label">📊 Cash + XE</div>
                    <div class="value">{{ number_format($totalCashXe, 2) }}</div>
                </td>
                <td width="25%">
                    <div class="label">📈 Average per Record</div>
                    <div class="value">{{ $totalRecords > 0 ? number_format($totalCashXe / $totalRecords, 2) : '0.00' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th class="col-id">ID</th>
                <th class="col-sno">S.No</th>
                <th class="col-subject">Subj</th>
                <th class="col-head">Head</th>
                <th class="col-month">Mon</th>
                <th class="col-dr-cr-code">DR/CR Code</th>
                <th class="col-head-code">Head Code</th>
                <th class="col-program">Prog</th>
                <th class="col-project">Proj</th>
                <th class="col-sub-project">Sub Proj</th>
                <th class="col-object">Obj</th>
                <th class="col-item">Item</th>
                <th class="col-funding">Fund</th>
                <th class="col-dr-cr">DR/CR</th>
                <th class="col-cash-xe">Cash+XE</th>
                <th class="col-head-account">Head Acc</th>
                <th class="col-imprest">Imprest No</th>
                <th class="col-cash">Cash</th>
                <th class="col-xe">XE</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
            <tr>
                <td class="col-id">{{ $record->id }}</td>
                <td class="col-sno">{{ $record->s_no }}</td>
                <td class="col-subject">{{ $record->subject ?? 'N/A' }}</td>
                <td class="col-head">{{ $record->head ?? 'N/A' }}</td>
                <td class="col-month">{{ $record->month ?? 'N/A' }}</td>
                <td class="col-dr-cr-code">{{ $record->dr_cr_code ?? 'N/A' }}</td>
                <td class="col-head-code">{{ $record->head_code ?? 'N/A' }}</td>
                <td class="col-program">{{ $record->program ?? 'N/A' }}</td>
                <td class="col-project">{{ $record->project ?? 'N/A' }}</td>
                <td class="col-sub-project">{{ $record->sub_project ?? 'N/A' }}</td>
                <td class="col-object">{{ $record->object ?? 'N/A' }}</td>
                <td class="col-item">{{ $record->item ?? 'N/A' }}</td>
                <td class="col-funding">{{ $record->funding ?? 'N/A' }}</td>
                <td class="col-dr-cr">
                    @if($record->dr_cr == 'DR')
                        <span class="badge-dr">DR</span>
                    @elseif($record->dr_cr == 'CR')
                        <span class="badge-cr">CR</span>
                    @else
                        {{ $record->dr_cr ?? 'N/A' }}
                    @endif
                </td>
                <td class="col-cash-xe">{{ number_format($record->cash_xe, 2) }}</td>
                <td class="col-head-account">{{ $record->head_account ?? 'N/A' }}</td>
                <td class="col-imprest">{{ $record->imprest_acc_no ?? 'N/A' }}</td>
                <td class="col-cash">{{ number_format($record->cash, 2) }}</td>
                <td class="col-xe">{{ number_format($record->xe, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="19" style="text-align: center; padding: 50px;">
                    <strong>No records found matching the criteria</strong>
                </td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #34495e; color: white; font-weight: bold;">
                <td colspan="14" style="text-align: right;"><strong>TOTAL:</strong></td>
                <td class="col-cash-xe"><strong>{{ number_format($totalCashXe, 2) }}</strong></td>
                <td class="col-head-account"></td>
                <td class="col-imprest"></td>
                <td class="col-cash"><strong>{{ number_format($totalCash, 2) }}</strong></td>
                <td class="col-xe"><strong>{{ number_format($totalXe, 2) }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <!-- Summary Section -->
    <div class="summary">
        <table>
            <tr>
                <td width="20%"><strong>DR Total:</strong> {{ number_format($records->where('dr_cr', 'DR')->sum('cash_xe'), 2) }}</td>
                <td width="20%"><strong>CR Total:</strong> {{ number_format($records->where('dr_cr', 'CR')->sum('cash_xe'), 2) }}</td>
                <td width="20%"><strong>Balance:</strong> {{ number_format($records->where('dr_cr', 'DR')->sum('cash_xe') - $records->where('dr_cr', 'CR')->sum('cash_xe'), 2) }}</td>
                <td width="20%"><strong>DR Records:</strong> {{ $records->where('dr_cr', 'DR')->count() }}</td>
                <td width="20%"><strong>CR Records:</strong> {{ $records->where('dr_cr', 'CR')->count() }}</td>
            </tr>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <table width="100%" style="border: none;">
            <tr>
                <td align="left">Generated by: Finance Management System</td>
                <td align="center"><span class="page-number"></span></td>
                <td align="right">Confidential Document</td>
            </tr>
        </table>
    </div>
</body>
</html>