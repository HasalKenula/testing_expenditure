<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Supplementary Budget | Smart Finance</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(145deg, #eef2ff 0%, #e0e9f5 100%);
            font-family: 'Inter', system-ui, 'Segoe UI', -apple-system, 'Poppins', sans-serif;
            padding: 2rem 1.5rem;
            min-height: 100vh;
        }

        /* main container */
        .main-dashboard {
            max-width: 1600px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        /* form wrapper */
        .form-wrapper {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(2px);
            border-radius: 2rem;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.25), 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: all 0.2s;
        }

        /* header area */
        .form-header {
            background: linear-gradient(115deg, #0f2b3d, #1b4a6e, #0f3b4f);
            padding: 1.8rem 2.5rem;
            color: white;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .form-header h1 {
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-header h1 span {
            background: #fbbf24;
            font-size: 1.2rem;
            padding: 0.2rem 0.7rem;
            border-radius: 60px;
            color: #1e293b;
        }

        .form-header p {
            margin-top: 8px;
            opacity: 0.85;
            font-size: 0.9rem;
            font-weight: 400;
        }

        /* form card */
        .budget-form {
            padding: 2.4rem 2.5rem;
        }

        .field-group {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.2rem 1.8rem;
            margin-bottom: 2rem;
        }

        .input-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .input-field label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #4b5565;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .input-field input {
            padding: 12px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            background: #ffffff;
            transition: all 0.2s ease;
            outline: none;
            font-family: 'Inter', monospace;
            color: #0f172a;
        }

        .input-field input:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2);
            background: #fffef7;
        }

        .input-field input::placeholder {
            color: #9ca3af;
            font-weight: 400;
            font-size: 0.85rem;
        }

        /* special accent for amounts */
        .input-field.amount-highlight input {
            background: #fffaf0;
            border-color: #fed7aa;
        }

        .input-field.amount-highlight label {
            color: #c2410c;
        }

        /* button area */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
            justify-content: flex-start;
            align-items: center;
        }

        .btn-submit {
            background: linear-gradient(100deg, #f97316, #ea580c);
            border: none;
            padding: 14px 32px;
            border-radius: 40px;
            font-weight: 700;
            font-size: 0.9rem;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 6px 14px rgba(234, 88, 12, 0.3);
            letter-spacing: 0.3px;
        }

        .btn-submit:hover {
            background: linear-gradient(100deg, #ea580c, #c2410c);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(234, 88, 12, 0.4);
        }

        .btn-reset {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 12px 28px;
            border-radius: 40px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.85rem;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            transform: translateY(-1px);
        }

        hr {
            margin: 0.5rem 0 1.5rem;
            border: 0;
            height: 2px;
            background: linear-gradient(90deg, #f97316, #ffd89a, transparent);
        }

        /* alert / session messages */
        .alert-success {
            background: #e6f9ed;
            border-left: 6px solid #10b981;
            padding: 1rem 1.5rem;
            border-radius: 1.2rem;
            margin-bottom: 1.8rem;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            color: #0a5c2e;
        }

        .alert-success::before {
            content: "✔️";
            font-size: 1.2rem;
        }

        .alert-error {
            background: #fee2e2;
            border-left: 6px solid #ef4444;
            padding: 1rem 1.5rem;
            border-radius: 1.2rem;
            margin-bottom: 1.8rem;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            color: #991b1b;
        }

        .alert-error::before {
            content: "⚠️";
            font-size: 1.2rem;
        }

        /* info note */
        .info-note {
            background: #fefce8;
            border-radius: 1rem;
            padding: 12px 20px;
            font-size: 0.75rem;
            color: #854d0e;
            margin-top: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #fde047;
        }

        .badge-req {
            background: #fee2e2;
            color: #b91c1c;
            font-size: 0.6rem;
            padding: 2px 8px;
            border-radius: 30px;
            margin-left: 6px;
        }

        /* ========= TABLE SECTION STYLES ========= */
        .records-wrapper {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 2rem;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.2), 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            padding: 1.8rem 0 2rem 0;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap;
            padding: 0 2rem 1.2rem 2rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .table-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #1f2b6b, #2a3f9e);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .record-count {
            background: #eef2ff;
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #1e40af;
        }

        .table-container {
            overflow-x: auto;
            padding: 0 0.5rem;
        }

        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 0.5rem;
            font-size: 0.85rem;
        }

        .data-table th {
            background: linear-gradient(110deg, #1e2f6e, #142050);
            color: white;
            font-weight: 600;
            padding: 14px 12px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        .data-table td {
            background-color: #ffffff;
            padding: 12px 12px;
            border-bottom: 1px solid #ecf3fa;
            color: #1e293b;
            font-weight: 500;
            white-space: nowrap;
        }

        .data-table tr:hover td {
            background: #fef9f2;
            transition: 0.1s;
        }

        .data-table th:first-child { border-top-left-radius: 16px; }
        .data-table th:last-child { border-top-right-radius: 16px; }

        .amount-positive {
            font-weight: 700;
            color: #0f5e3a;
            font-family: monospace;
        }

        .badge-id {
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .action-btns {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-delete {
            background: #fee2e2;
            border: none;
            padding: 6px 16px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.75rem;
            color: #b91c1c;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-delete:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-1px);
        }

        .empty-row td {
            text-align: center;
            padding: 3rem !important;
            color: #6c757d;
            background: #fafcff;
            font-style: italic;
        }

        @media (max-width: 750px) {
            body {
                padding: 1rem;
            }
            .budget-form, .table-header {
                padding: 1.5rem;
            }
            .field-group {
                grid-template-columns: 1fr;
            }
            .form-header h1 {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>

<div class="main-dashboard">
    <!-- FORM SECTION -->
    <div class="form-wrapper">
        <div class="form-header">
            <h1>
                📋 Supplementary Budget Register
                <span>v.2</span>
            </h1>
            <p>Add additional allocations · FR66P / FR66M adjustments · Track supplementary amounts</p>
        </div>

        <div class="budget-form">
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

            <!-- ORIGINAL FORM - COMPLETE FUNCTIONALITY PRESERVED -->
            <form action="{{ route('supplementary.store') }}"
                  method="POST"
                  id="supplementaryForm">
                @csrf

                <div class="field-group">
                    <div class="input-field">
                        <label>📌 ORDER NUMBER <span class="badge-req">optional</span></label>
                        <input type="text" name="order_number" placeholder="e.g., PO-2410 / REF-001" value="{{ old('order_number') }}">
                    </div>

                    <div class="input-field">
                        <label>📅 YEAR</label>
                        <input type="number" name="year" placeholder="2025" value="{{ old('year') }}">
                    </div>

                    <div class="input-field">
                        <label>🌙 MONTH</label>
                        <input type="text" name="month" placeholder="January / MAR / 04" value="{{ old('month') }}">
                    </div>

                    <div class="input-field">
                        <label>🏷️ HEAD</label>
                        <input type="text" name="head" placeholder="Head code / dept." value="{{ old('head') }}">
                    </div>

                    <div class="input-field">
                        <label>📊 PROGRAM</label>
                        <input type="text" name="program" placeholder="Program identifier" value="{{ old('program') }}">
                    </div>

                    <div class="input-field">
                        <label>📁 PROJECT</label>
                        <input type="text" name="project" placeholder="Project name / ID" value="{{ old('project') }}">
                    </div>

                    <div class="input-field">
                        <label>🔖 SUB PROJECT</label>
                        <input type="text" name="subproject" placeholder="Sub-project detail" value="{{ old('subproject') }}">
                    </div>

                    <div class="input-field">
                        <label>📦 OBJECT</label>
                        <input type="text" name="object" placeholder="Object classification" value="{{ old('object') }}">
                    </div>

                    <div class="input-field">
                        <label>🧩 SUB OBJECT</label>
                        <input type="text" name="subobject" placeholder="Sub-object code" value="{{ old('subobject') }}">
                    </div>

                    <div class="input-field amount-highlight">
                        <label>💰 FR66P (Provisional)</label>
                        <input type="number" step="0.01" name="fr66p" placeholder="0.00" value="{{ old('fr66p') }}">
                    </div>

                    <div class="input-field amount-highlight">
                        <label>💸 FR66M (Modified)</label>
                        <input type="number" step="0.01" name="fr66m" placeholder="0.00" value="{{ old('fr66m') }}">
                    </div>

                    <div class="input-field amount-highlight">
                        <label>✨ SUPPLEMENTARY AMOUNT</label>
                        <input type="number" step="0.01" name="supplementary_amount" placeholder="Additional budget" value="{{ old('supplementary_amount') }}">
                    </div>
                </div>

                <hr>

                <div class="action-buttons">
                    <button type="submit" class="btn-submit">
                        ➕ Add Supplementary Record
                    </button>
                    <button type="reset" class="btn-reset" onclick="resetFormFields(); return false;">
                        🧹 Clear fields
                    </button>
                </div>

                <div class="info-note">
                    💡 <strong>Note:</strong> All fields are optional except the ones you define in backend validation. 
                    FR66P, FR66M, and Supplementary Amount accept decimals.
                </div>
            </form>
        </div>
    </div>

    <!-- TABLE SECTION: DISPLAY ALL SUPPLEMENTARY RECORDS -->
    <div class="records-wrapper">
        <div class="table-header">
            <h2>
                📋 Supplementary Records
                <span style="font-size:0.8rem;">&nbsp;|&nbsp; Budget overview</span>
            </h2>
            <div class="record-count">
                📊 Total: {{ $records->count() }} entries
            </div>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Order #</th>
                        <th>Year</th>
                        <th>Month</th>
                        <th>Head</th>
                        <th>Program</th>
                        <th>Project</th>
                        <th>Subproject</th>
                        <th>Object</th>
                        <th>Sub Object</th>
                        <th>FR66P (₹)</th>
                        <th>FR66M (₹)</th>
                        <th>Supplementary (₹)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $row)
                        <tr>
                            <td><span class="badge-id">#{{ $row->id }}</span></td>
                            <td>{{ $row->order_number ?? '—' }}</td>
                            <td>{{ $row->year ?? '—' }}</td>
                            <td>{{ $row->month ?? '—' }}</td>
                            <td>{{ $row->head ?? '—' }}</td>
                            <td>{{ $row->program ?? '—' }}</td>
                            <td>{{ $row->project ?? '—' }}</td>
                            <td>{{ $row->subproject ?? '—' }}</td>
                            <td>{{ $row->object ?? '—' }}</td>
                            <td>{{ $row->subobject ?? '—' }}</td>
                            <td class="amount-positive">{{ number_format($row->fr66p ?? 0, 2) }}</td>
                            <td class="amount-positive">{{ number_format($row->fr66m ?? 0, 2) }}</td>
                            <td class="amount-positive" style="font-weight:800; color:#c2410c;">{{ number_format($row->supplementary_amount ?? 0, 2) }}</td>
                            <td class="action-btns">
                                <form action="{{ route('supplementary.delete', $row->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this supplementary record?')">
                                        🗑️ Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="14" style="text-align:center; padding: 2.5rem;">
                                📭 No supplementary records found. Use the form above to add your first entry.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($records->count() > 0)
        <div style="padding: 1rem 2rem 0.5rem 2rem; font-size:0.7rem; color:#5b6e8c; text-align:right; border-top:1px solid #edf2f7; margin-top:1rem;">
            ⚡ Showing latest supplementary entries | Use delete action to remove records
        </div>
        @endif
    </div>
</div>

<script>
    // Reset all input fields inside the supplementary form (CSRF token preserved)
    function resetFormFields() {
        const form = document.getElementById('supplementaryForm');
        const inputs = form.querySelectorAll('input:not([type="hidden"])');
        inputs.forEach(input => {
            if (input.type !== 'button' && input.type !== 'submit') {
                input.value = '';
            }
        });
        const resetBtn = document.querySelector('.btn-reset');
        const originalText = resetBtn.innerHTML;
        resetBtn.innerHTML = '✓ Cleared!';
        setTimeout(() => {
            resetBtn.innerHTML = originalText;
        }, 1200);
    }

    // UI micro-interactions
    document.querySelectorAll('.input-field input').forEach(field => {
        field.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.01)';
            this.parentElement.style.transition = '0.1s';
        });
        field.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });
</script>

</body>
</html>