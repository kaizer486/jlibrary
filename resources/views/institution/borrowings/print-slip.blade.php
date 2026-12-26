<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Borrowing Slip' }} — {{ $institution->name }}</title>
    <style>
        @page { size: A4; margin: 15mm; }
        * { font-family: 'Helvetica Neue', Arial, sans-serif; box-sizing: border-box; }
        body { margin: 0; padding: 20px; color: #1a1a2e; background: #fff; font-size: 13px; }

        .header {
            display: flex; justify-content: space-between; align-items: flex-start;
            border-bottom: 3px solid #1a1a2e; padding-bottom: 12px; margin-bottom: 16px;
        }
        .header-left h1 { margin: 0; font-size: 22px; font-weight: 700; }
        .header-left .subtitle { margin: 4px 0 0; font-size: 12px; color: #6b7280; }
        .header-right { text-align: right; font-size: 11px; color: #6b7280; }
        .header-right .code {
            font-family: 'Courier New', monospace; font-size: 16px; font-weight: 700;
            color: #db570a; background: #fff8f0; padding: 4px 10px;
            border-radius: 6px; border: 1px solid #fed7aa; margin-top: 4px; display: inline-block;
        }

        .info-bar {
            background: #f9fafb; padding: 10px 14px; border-radius: 8px;
            margin-bottom: 16px; font-size: 12px;
        }

        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        thead { background: #1a1a2e; color: #fff; }
        th {
            padding: 8px 10px; text-align: left; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.05em; font-size: 10px;
        }
        th.num { width: 36px; text-align: center; }
        th.name { width: 18%; }
        th.class { width: 10%; }
        th.book { width: 22%; }
        th.req { width: 11%; }
        th.due { width: 11%; }
        th.handled { width: 15%; }
        th.status { width: 11%; }

        td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        td.num { text-align: center; color: #9ca3af; font-weight: 600; }
        td.name { font-weight: 600; color: #1a1a2e; }
        td.class { color: #4b5563; }
        td.book { color: #1a1a2e; }
        td.book .book-title { font-weight: 600; }
        td.book .book-code { font-size: 10px; color: #6b7280; font-family: 'Courier New', monospace; }
        td.req, td.due { color: #4b5563; font-size: 11px; }
        td.due.overdue { color: #dc2626; font-weight: 700; }
        td.handled { color: #4b5563; font-size: 11px; font-weight: 600; }
        td.status .pill {
            display: inline-block; padding: 2px 8px; border-radius: 999px;
            font-size: 10px; font-weight: 700; text-transform: uppercase;
        }
        .pill-active { background: #dbeafe; color: #1e40af; }
        .pill-overdue { background: #fee2e2; color: #991b1b; }
        .pill-returned { background: #d1fae5; color: #065f46; }
        .pill-lost { background: #f3f4f6; color: #374151; }

        tr:nth-child(even) td { background: #fafbfc; }

        .footer {
            margin-top: 24px; padding-top: 12px; border-top: 1px solid #e5e7eb;
            font-size: 10px; color: #9ca3af; text-align: center;
        }

        .signature {
            display: flex; justify-content: space-between; margin-top: 40px; padding-top: 20px;
        }
        .signature-box {
            flex: 1; max-width: 45%; text-align: center;
            border-top: 1px solid #1a1a2e; padding-top: 6px; font-size: 10px; color: #6b7280;
        }

        .no-print { text-align: center; margin-bottom: 20px; }
        .no-print button, .no-print a {
            display: inline-flex; align-items: center; gap: 6px; padding: 8px 20px;
            border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer;
            text-decoration: none; margin: 0 4px;
        }
        .no-print .btn-print { background: #db570a; color: white; border: none; }
        .no-print .btn-print:hover { background: #c44a08; }
        .no-print .btn-back { background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; }

        @media print {
            body { padding: 0; }
            .no-print { display: none; }
            thead { background: #1a1a2e !important; color: #fff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            td.status .pill { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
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
        <a class="btn-back" href="{{ route('institution.borrowings.index') }}">
            ← Back to Borrowings
        </a>
    </div>

    <div class="header">
        <div class="header-left">
            <h1>{{ $institution->name }}</h1>
            <p class="subtitle">{{ $title ?? 'Borrowing Slip' }}</p>
        </div>
        <div class="header-right">
            <div>Institution Code</div>
            <div class="code">{{ $institution->institution_code }}</div>
        </div>
    </div>

    <div class="info-bar">
        <strong>{{ $subtitle ?? '' }}</strong>
        <div style="margin-top: 4px;">
            Total rows: <strong>{{ $borrowings->count() }}</strong>
        </div>
    </div>

    @if($borrowings->count() > 0)
        <table>
            <thead>
                <tr>
                    <th class="num">#</th>
                    <th class="name">Name</th>
                    <th class="class">Class / Level</th>
                    <th class="book">Book</th>
                    <th class="req">Request Date</th>
                    <th class="due">Due Date</th>
                    <th class="handled">Handed Over By</th>
                    <th class="status">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrowings as $index => $b)
                    @php
                        $user = $b->user;
                        $book = $b->book;

                        $statusLabel = 'Active';
                        $statusClass = 'pill-active';

                        if ($b->status === 'returned') {
                            $statusLabel = 'Returned';
                            $statusClass = 'pill-returned';
                        } elseif ($b->status === 'lost') {
                            $statusLabel = 'Lost';
                            $statusClass = 'pill-lost';
                        } elseif ($b->isOverdue()) {
                            $statusLabel = 'Overdue';
                            $statusClass = 'pill-overdue';
                        }

                        // Librarian who handed out the book — prefer the free-text
                        // handed_over_by column; fall back to the borrowedBy relation.
                        $handledBy = $b->handed_over_by
                            ?: ($b->borrowedBy->full_name ?? null)
                            ?: '—';
                    @endphp
                    <tr>
                        <td class="num">{{ $index + 1 }}</td>
                        <td class="name">{{ $user->full_name ?? '—' }}</td>
                        <td class="class">{{ $user->class_level ?? '—' }}</td>
                        <td class="book">
                            <div class="book-title">{{ $book->title ?? '—' }}</div>
                            @if($book && $book->isbn)
                                <div class="book-code">{{ $book->isbn }}</div>
                            @endif
                        </td>
                        <td class="req">{{ $b->borrowed_at ? $b->borrowed_at->format('M d, Y') : '—' }}</td>
                        <td class="due {{ $b->isOverdue() ? 'overdue' : '' }}">
                            {{ $b->due_date ? $b->due_date->format('M d, Y') : '—' }}
                        </td>
                        <td class="handled">{{ $handledBy }}</td>
                        <td class="status"><span class="pill {{ $statusClass }}">{{ $statusLabel }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="signature">
            <div class="signature-box">Borrower's Signature</div>
            <div class="signature-box">Librarian's Signature</div>
        </div>
    @else
        <div style="text-align: center; padding: 40px; color: #9ca3af;">
            No borrowings found.
        </div>
    @endif

    <div class="footer">
        Generated by JLIBRARY · {{ now()->format('M d, Y H:i:s') }}
    </div>

</body>
</html>