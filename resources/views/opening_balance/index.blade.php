<!DOCTYPE html>
<html>
<head>
    <title>Opening Balance</title>

    <style>

        body{
            font-family: Arial;
            padding:20px;
        }

        .container{
            width:1200px;
            margin:auto;
        }

        input{
            width:250px;
            padding:8px;
            margin-bottom:10px;
        }

        button{
            padding:10px 15px;
            cursor:pointer;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table th,
        table td{
            border:1px solid #ccc;
            padding:8px;
        }

        table th{
            background:#1c2d8c;
            color:white;
        }

    </style>

</head>
<body>

<div class="container">

    <h2>Opening Balance Management</h2>

    @if(session('success'))
        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    <form action="{{ route('opening.store') }}" method="POST">

        @csrf

        <input
            type="number"
            name="year"
            placeholder="Year"
            required
        >

        <br>

        <input
            type="number"
            name="head"
            placeholder="Head"
            required
        >

        <br>

        <input
            type="number"
            step="0.01"
            name="opening_balance"
            placeholder="Opening Balance"
            required
        >

        <br>

        <button type="submit">
            Add
        </button>

    </form>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Head</th>
                <th>Year</th>
                <th>Opening Balance</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        @foreach($records as $row)

            <tr>

                <td>{{ $row->id }}</td>
                <td>{{ $row->head }}</td>
                <td>{{ $row->year }}</td>
                <td>{{ number_format($row->opening_balance,2) }}</td>

                <td>

                    <a href="{{ route('opening.edit',$row->id) }}">
                        Edit
                    </a>

                    <form
                        action="{{ route('opening.delete',$row->id) }}"
                        method="POST"
                        style="display:inline"
                    >

                        @csrf
                        @method('DELETE')

                        <button type="submit">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

</body>
</html>



<!DOCTYPE html>
<html>
<head>
    <title>Opening Balance | Finance Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Inter', system-ui, -apple-system, 'Poppins', Arial, sans-serif;
            background: linear-gradient(145deg, #f0f7ff 0%, #e9f0fa 100%);
            padding: 40px 24px;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(2px);
            border-radius: 2rem;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.25), 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 2rem 2rem 2.5rem;
            transition: all 0.2s ease;
        }

        /* header section */
        h2 {
            font-size: 1.9rem;
            font-weight: 700;
            background: linear-gradient(135deg, #1f2b6b, #2a3f9e, #1e3a8a);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
            margin-bottom: 0.25rem;
            display: inline-block;
            border-left: 6px solid #f97316;
            padding-left: 1rem;
        }

        .sub {
            color: #4b5563;
            margin-bottom: 2rem;
            font-size: 0.95rem;
            font-weight: 500;
            border-bottom: 2px solid #e2e8f0;
            display: inline-block;
            padding-bottom: 4px;
        }

        /* success flash */
        p[style*="color:green"] {
            background: #e6f9ed;
            border-left: 6px solid #10b981;
            color: #0a5c2e !important;
            padding: 12px 18px;
            border-radius: 18px;
            margin-bottom: 28px;
            font-weight: 500;
            font-size: 0.9rem;
            box-shadow: 0 1px 2px rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        p[style*="color:green"]::before {
            content: "✓";
            font-weight: bold;
            font-size: 1.2rem;
            background: #10b981;
            color: white;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 6px;
        }

        /* form card */
        form[action*="opening.store"] {
            background: #ffffff;
            padding: 1.5rem 1.8rem;
            border-radius: 1.5rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0,0,0,0.02);
            border: 1px solid rgba(59, 130, 246, 0.15);
            transition: all 0.2s;
        }

        input {
            width: 280px;
            padding: 12px 16px;
            margin-bottom: 14px;
            margin-right: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 60px;
            font-size: 0.9rem;
            background: #fefefe;
            transition: 0.2s;
            outline: none;
            font-weight: 500;
            color: #0f172a;
        }

        input:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2);
            background: #fff;
        }

        button[type="submit"] {
            background: linear-gradient(95deg, #f97316, #ea580c);
            border: none;
            padding: 12px 28px;
            border-radius: 60px;
            font-weight: 600;
            font-size: 0.9rem;
            color: white;
            box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3);
            transition: all 0.2s;
            margin-top: 4px;
        }

        button[type="submit"]:hover {
            background: linear-gradient(95deg, #ea580c, #c2410c);
            transform: translateY(-2px);
            box-shadow: 0 10px 18px rgba(234, 88, 12, 0.4);
            cursor: pointer;
        }

        /* table design */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 28px;
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
        }

        table th {
            background: linear-gradient(110deg, #1e2f6e, #142050);
            color: white;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 12px;
            border: none;
        }

        table td {
            background-color: #ffffff;
            padding: 12px 12px;
            border-bottom: 1px solid #eef2f6;
            border-right: 1px solid #edf2f7;
            color: #1e293b;
            font-weight: 500;
            font-size: 0.9rem;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        table th:first-child { border-top-left-radius: 16px; }
        table th:last-child { border-top-right-radius: 16px; }

        table tr:hover td {
            background: #fef9f2;
            transition: 0.1s;
        }

        /* actions styling */
        td:last-child {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        a {
            text-decoration: none;
            background: #eef2ff;
            color: #2563eb;
            padding: 6px 14px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.75rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        a:hover {
            background: #2563eb;
            color: white;
            transform: scale(0.97);
            box-shadow: 0 2px 6px rgba(37,99,235,0.3);
        }

        td form {
            display: inline;
            margin: 0;
        }

        td form button {
            background: #fee2e2;
            border: none;
            padding: 6px 14px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.75rem;
            color: #b91c1c;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: none;
        }

        td form button:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-1px);
        }

        /* empty row styling */
        tbody tr td[colspan="5"] {
            text-align: center;
            padding: 32px;
            color: #6c757d;
            background: #fafcff;
            font-style: italic;
        }

        /* add responsiveness */
        @media (max-width: 750px) {
            .container {
                padding: 1.2rem;
            }
            input {
                width: 100%;
                margin-right: 0;
            }
            button[type="submit"] {
                width: 100%;
            }
            td:last-child {
                flex-direction: column;
                align-items: flex-start;
            }
            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }

        /* decorative badge */
        .badge-light {
            background: #f1f5f9;
            border-radius: 40px;
            font-size: 0.7rem;
            display: inline-block;
            padding: 4px 10px;
            margin-left: 12px;
            font-weight: normal;
            color: #334155;
        }

        /* head row subtle icons */
        th::before {
            content: "▍";
            margin-right: 8px;
            font-weight: 400;
            opacity: 0.8;
        }

        /* improve number formatting */
        td:nth-child(4) {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            color: #0f3b2c;
            background: #f8fafc;
        }
    </style>

</head>
<body>

<div class="container">

    <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap;">
        <div>
            <h2>📁 Opening Balance Management</h2>
            <div class="sub">Finance ledger · Yearly records</div>
        </div>
        <div class="badge-light">⚡ Real‑time balances</div>
    </div>

    @if(session('success'))
        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    <!-- STORE FORM - no functional changes, only UI enrichment -->
    <form action="{{ route('opening.store') }}" method="POST">
        @csrf

        <input
            type="number"
            name="year"
            placeholder="📅 Year (e.g., 2025)"
            required
        >

        <input
            type="number"
            name="head"
            placeholder="🏷️ Head code / ID"
            required
        >

        <input
            type="number"
            step="0.01"
            name="opening_balance"
            placeholder="💰 Opening Balance"
            required
        >

        <button type="submit">
            + Add opening record
        </button>
    </form>

    <!-- TABLE SECTION - fully dynamic with original blade variables -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Head</th>
                <th>Year</th>
                <th>Opening Balance</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($records as $row)
            <tr>
                <td style="font-weight: 600; color:#1e293b;">#{{ $row->id }}</td>
                <td>{{ $row->head }}</td>
                <td>{{ $row->year }}</td>
                <td style="font-weight: 700; color: #0f5e3a;">{{ number_format($row->opening_balance,2) }}</td>
                <td>
                    <a href="{{ route('opening.edit', $row->id) }}">
                        ✏️ Edit
                    </a>

                    <form
                        action="{{ route('opening.delete', $row->id) }}"
                        method="POST"
                        style="display:inline"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit">
                            🗑️ Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach

        @if($records->isEmpty())
            <tr>
                <td colspan="5" style="text-align: center; padding: 3rem;">
                    🌱 No opening balance records found. <br> Add your first entry using the form above.
                </td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- subtle summary decoration (optional, no functional impact) -->
    @if(!$records->isEmpty())
        <div style="margin-top: 1.4rem; text-align: right; font-size:0.75rem; color:#5b6e8c; border-top:1px solid #e4e9f2; padding-top:1rem;">
            💡 Total records: {{ $records->count() }} | Manage yearly opening balances with ease
        </div>
    @endif

</div>

</body>
</html>