<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Pojok Cafe</title>
    <style>
        @page { margin: 22mm 14mm 20mm 14mm; }

        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9.5pt; color: #1F2937; margin: 0; }

        .kop { width: 100%; border-bottom: 2.5px solid #D97D54; padding-bottom: 8px; margin-bottom: 14px; }
        .kop td { vertical-align: bottom; }
        .brand { font-size: 20pt; font-weight: bold; color: #D97D54; }
        .brand-sub { font-size: 8.5pt; color: #6B7280; }
        .doc-title { font-size: 13pt; font-weight: bold; text-align: right; }
        .doc-meta { font-size: 8.5pt; color: #4B5563; text-align: right; line-height: 1.5; }

        .summary { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .summary td { padding: 0 4px; vertical-align: top; }
        .summary td:first-child { padding-left: 0; }
        .summary td:last-child { padding-right: 0; }
        .summary .card { background: #FBF1EC; border: 1px solid #F0D5C7; border-radius: 6px; padding: 9px 11px; }
        .summary .label { font-size: 8pt; color: #6B7280; text-transform: uppercase; letter-spacing: 0.3px; }
        .summary .value { font-size: 13pt; font-weight: bold; color: #111827; margin-top: 3px; }
        .summary .value.money { color: #15803D; }

        h3 { font-size: 10.5pt; margin: 0 0 6px; color: #111827; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data thead { display: table-header-group; }
        table.data th { background: #D97D54; color: #FFFFFF; font-size: 8.5pt; font-weight: bold; text-align: left; padding: 6px 7px; border: 1px solid #C96C43; }
        table.data td { padding: 5px 7px; border: 1px solid #E5E7EB; vertical-align: top; font-size: 8.5pt; }
        table.data tr.even td { background: #FAFAFA; }
        table.data tr { page-break-inside: avoid; }
        table.data tfoot td { background: #F3E1D8; font-weight: bold; border: 1px solid #E5C7B8; }
        .center { text-align: center; }
        .right { text-align: right; white-space: nowrap; }
        .nowrap { white-space: nowrap; }
        .muted { color: #6B7280; }
        .empty { text-align: center; color: #6B7280; padding: 18px; }

        .badge { display: inline-block; padding: 1px 6px; border-radius: 8px; font-size: 7.5pt; font-weight: bold; }
        .badge-pending { background: #FEF3C7; color: #92400E; }
        .badge-confirmed { background: #DBEAFE; color: #1E40AF; }
        .badge-completed { background: #DCFCE7; color: #166534; }
        .badge-cancelled { background: #FEE2E2; color: #991B1B; }

        .note { margin-top: 10px; font-size: 8pt; color: #6B7280; }

        .footer { position: fixed; bottom: -12mm; left: 0; right: 0; font-size: 7.5pt; color: #9CA3AF; border-top: 1px solid #E5E7EB; padding-top: 4px; }
    </style>
</head>
<body>
    <div class="footer">Pojok Cafe &middot; @yield('title') &middot; Dicetak {{ $printedAt->format('d M Y, H:i') }} WIB</div>

    <table class="kop">
        <tr>
            <td>
                <div class="brand">Pojok Cafe</div>
                <div class="brand-sub">Sistem Reservasi &amp; Pemesanan</div>
            </td>
            <td>
                <div class="doc-title">@yield('title')</div>
                <div class="doc-meta">
                    Periode: <strong>{{ $periodLabel }}</strong><br>
                    Dicetak: {{ $printedAt->format('d M Y, H:i') }} WIB
                </div>
            </td>
        </tr>
    </table>

    @yield('content')
</body>
</html>
