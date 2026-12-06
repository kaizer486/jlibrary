<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Enrollment Slip' }} — {{ $institution->name }}</title>
    <style>
        @page {
            size: A4;
            margin: 15mm 15mm 15mm 15mm;
        }

        * {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            color: #1a1a2e;
            background: #ffffff;
            font-size: 13px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #1a1a2e;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .header-left h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #1a1a2e;
        }

        .header-left .subtitle {
            margin: 4px 0 0 0;
            font-size: 12px;
            color: #6b7280;
        }

        .header-right {
            text-align: right;
            font-size: 11px;
            color: #6b7280;
        }

        .header-right .code {
            font-family: 'Courier New', monospace;
            font-size: 16px;
            font-weight: 700;
            color: #db570a;
            background: #fff8f0;
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid #fed7aa;
            margin-top: 4px;
            display: inline-block;
        }

        .info-bar {
            background: #f9fafb;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 12px;
        }

        .info-bar strong {
            color: #1a1a2e;
        }

        .info-bar code {
            background: #ffffff;
            padding: 2px 6px;
            border-radius: 4px;
            border: 1px solid #e5e7eb;
            font-family: 'Courier New', monospace;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        thead {
            background: #1a1a2e;
            color: #ffffff;
        }

        th {
            padding: 8px 10px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 10px;
        }

        th.num { width: 40px; text-align: center; }
        th.name { width: 30%; }
        th.class { width: 15%; }
        th.login { width: 30%; }
        th.password { width: 15%; }

        td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }

        td.num {
            text-align: center;
            color: #9ca3af;
            font-weight: 600;
        }

        td.name {
            font-weight: 600;
            color: #1a1a2e;
        }

        td.class {
            color: #4b5563;
        }

        td.login code {
            font-family: 'Courier New', monospace;
            background: #fff8f0;
            padding: 3px 8px;
            border-radius: 4px;
            border: 1px solid #fed7aa;
            color: #92400e;
            font-weight: 600;
            font-size: 11px;
            display: inline-block;
            white-space: nowrap;
        }

        td.password code {
            font-family: 'Courier New', monospace;
            background: #ecfdf5;
            padding: 3px 8px;
            border-radius: 4px;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 0.1em;
            display: inline-block;
        }

        td.password .na {
            color: #9ca3af;
            font-size: 10px;
            font-style: italic;
        }

        tr:nth-child(even) td {
            background: #fafbfc;
        }

        .footer {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 1px solid #e5e7eb;
            font-size: 10px;
            color: #9ca3af;
            text-align: center;
        }

        .warning {
            margin-top: 16px;
            padding: 10px 14px;
            background: #fffbeb;
            border-left: 3px solid #f59e0b;
            border-radius: 4px;
            font-size: 11px;
            color: #78350f;
        }

        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }

        .no-print button, .no-print a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            margin: 0 4px;
        }

        .no-print .btn-print {
            background: #db570a;
            color: white;
            border: none;
        }

        .no-print .btn-print:hover {
            background: #c44a08;
        }

        .no-print .btn-back {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .no-print .btn-back:hover {
            background: #e5e7eb;
        }

        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
            thead {
                background: #1a1a2e !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            td.login code,
            td.password code {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6z"/>
            </svg>
            Print / Save as PDF
        </button>
        <a class="btn-back" href="{{ route('institution.enrollment.index') }}">
            ← Back
        </a>
    </div>

    <div class="header">
        <div class="header-left">
            <h1>{{ $institution->name }}</h1>
            <p class="subtitle">{{ $title ?? 'Enrollment Slip' }}</p>
        </div>
        <div class="header-right">
            <div>Institution Code</div>
            <div class="code">{{ $institution->institution_code }}</div>
        </div>
    </div>

    <div class="info-bar">
        <strong>{{ $subtitle ?? '' }}</strong>
        <div style="margin-top: 4px;">
            Login format: <code>CODE/firstname/lastname</code> · Institution code: <code>{{ $institution->institution_code }}</code>
        </div>
    </div>

    @if($rows->count() > 0)
        <table>
            <thead>
                <tr>
                    <th class="num">#</th>
                    <th class="name">Name</th>
                    <th class="class">Class / Level</th>
                    <th class="login">Login</th>
                    <th class="password">Password</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $index => $row)
                                       @php
                        $user = $row->user ?? null;
                        if (!$user && isset($row->user_id)) {
                            $user = \App\Models\User::find($row->user_id);
                        }
                        $name = $row->full_name ?? $user?->full_name ?? '—';
                        $classLevel = $user?->class_level ?? '—';
                        $login = $user?->loginIdentity() ?? '—';
                        // Password priority: explicit $passwordSource (single) > row->display_password (batch) > row->temp_password
                        $pwd = $passwordSource ?? ($row->display_password ?? ($row->temp_password ?? null));
                    @endphp
                    <tr>
                        <td class="num">{{ $index + 1 }}</td>
                        <td class="name">{{ $name }}</td>
                        <td class="class">{{ $classLevel }}</td>
                        <td class="login"><code>{{ $login }}</code></td>
                        <td class="password">
                            @if($pwd)
                                <code>{{ $pwd }}</code>
                            @else
                                <span class="na">Expired</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @php
            $rowsWithPassword = $rows->filter(function ($r) use ($passwordSource) {
                return $passwordSource
                    || ($r->display_password ?? null)
                    || ($r->temp_password ?? null);
            })->count();
            $rowsMissingPassword = $rows->count() - $rowsWithPassword;
        @endphp

        @if($rowsMissingPassword > 0)
            <div class="warning">
                <strong>Note:</strong> {{ $rowsMissingPassword }} {{ Str::plural('row', $rowsMissingPassword) }}
                {{ $rowsMissingPassword === 1 ? 'does' : 'do' }} not show a password because the 7-day
                storage window has expired. If a student has lost their password, use
                <strong>Edit Member → Reset Password</strong> to generate a new one.
            </div>
        @endif
    @else
        <div style="text-align: center; padding: 40px; color: #9ca3af;">
            No successfully created rows in this batch.
        </div>
    @endif

    <div class="footer">
        Generated by JLIBRARY · {{ now()->format('M d, Y H:i:s') }} ·
        {{ $rows->count() }} {{ Str::plural('student', $rows->count()) }} shown
    </div>

</body>
</html>