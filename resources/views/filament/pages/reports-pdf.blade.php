
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <title>{{ $title }} - BHW Connect</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #263B30;
        }

        .header {
            text-align: center;
            margin-bottom: 22px;
        }

        .header h1 {
            font-size: 22px;
            font-weight: bold;
            color: #176344;
            margin: 0 0 5px;
        }

        .header p {
            font-size: 10px;
            color: #829087;
            margin: 4px 0;
        }

        .header h2 {
            font-size: 16px;
            color: #263B30;
            margin-top: 15px;
        }

        .details {
            margin-bottom: 18px;
            padding: 12px;
            background: #EFF6F0;
            border: 1px solid #D5E5D9;
            border-radius: 5px;
            line-height: 1.8;
        }

        .details strong {
            color: #176344;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
            font-size: 8px;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        th {
            background: #176344;
            color: #FFFFFF;
            font-weight: bold;
            padding: 9px 6px;
            text-align: left;
            border: 1px solid #176344;
        }

        td {
            padding: 8px 6px;
            border: 1px solid #D5E2D9;
            color: #42574A;
            vertical-align: top;
            word-wrap: break-word;
        }

        tbody tr:nth-child(even) {
            background: #F4F8F4;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #829087;
        }

        .footer {
            margin-top: 25px;
            padding-top: 12px;
            border-top: 1px solid #D5E5D9;
            text-align: center;
            color: #829087;
            font-size: 8px;
            line-height: 1.7;
        }

        .footer strong {
            color: #176344;
        }
    </style>
</head>

<body>

    <div class="header">

        <h1>BHW CONNECT</h1>

        <p>
            Barangay Health Worker Resident Monitoring
            and Management System
        </p>

        <h2>{{ $title }}</h2>

    </div>

    <div class="details">

        <strong>Date From:</strong>
        {{ $dateFrom ?: 'All dates' }}

        &nbsp;&nbsp;&nbsp;

        <strong>Date To:</strong>
        {{ $dateTo ?: 'All dates' }}

        <br>

        <strong>Total Records:</strong>
        {{ count($data ?? []) }}

        <br>

        <strong>Generated:</strong>
        {{ now()->format('F d, Y h:i A') }}

    </div>

    <table>

        <thead>
            <tr>
                @foreach ($columns ?? [] as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>

            @forelse ($data ?? [] as $row)

                <tr>

                    @foreach ($columns ?? [] as $field => $heading)

                        <td>
                            {{ $row[$field] ?? '—' }}
                        </td>

                    @endforeach

                </tr>

            @empty

                <tr>
                    <td
                        colspan="{{ max(count($columns ?? []), 1) }}"
                        class="empty"
                    >
                        No records found for the selected report.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">

        <strong>BHW CONNECT</strong>
        <br>

        CONFIDENTIAL - For authorized barangay health
        personnel only.

        <br>

        This document contains confidential resident
        and health information.

    </div>

</body>
</html>
