<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $invoice->no_invoice }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #111;
            line-height: 1.5;
        }
        .page {
            padding: 50px 45px;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #000;
            padding-bottom: 18px;
            margin-bottom: 28px;
        }
        .header-left .company-name {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
            line-height: 1.1;
            color: #000;
        }
        .header-left .company-legal {
            font-size: 10px;
            color: #555;
            margin-top: 3px;
        }
        .header-left .company-detail {
            font-size: 9px;
            color: #666;
            margin-top: 8px;
            line-height: 1.5;
        }
        .header-right {
            text-align: right;
        }
        .header-right .doc-title {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #000;
        }
        .header-right .doc-no {
            font-size: 11px;
            color: #555;
            margin-top: 6px;
            font-family: 'Courier New', monospace;
            font-weight: 600;
        }

        /* Meta row */
        .meta-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 26px;
        }
        .bill-to {
            width: 55%;
        }
        .bill-to .label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: #888;
            margin-bottom: 4px;
        }
        .bill-to .name {
            font-size: 12px;
            font-weight: 700;
            color: #000;
        }
        .bill-to .detail {
            font-size: 10px;
            color: #555;
            margin-top: 2px;
            line-height: 1.5;
        }
        .invoice-meta {
            width: 40%;
            text-align: right;
        }
        .invoice-meta table {
            width: 100%;
            border-collapse: collapse;
        }
        .invoice-meta td {
            padding: 3px 0;
            font-size: 10px;
            vertical-align: top;
        }
        .invoice-meta td.label {
            color: #888;
            text-align: left;
            padding-right: 10px;
        }
        .invoice-meta td.value {
            color: #111;
            font-weight: 600;
            text-align: right;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1.5px solid #000;
            color: #000;
        }

        /* Items table */
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table.items th {
            background: #000;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 9px 12px;
            text-align: left;
        }
        table.items th.num, table.items td.num {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }
        table.items td {
            padding: 10px 12px;
            border-bottom: 1px solid #e5e5e5;
            font-size: 11px;
            vertical-align: top;
        }
        table.items td .item-name { font-weight: 600; color: #000; }
        table.items td .item-sub { font-size: 9px; color: #888; margin-top: 2px; }

        /* Totals */
        .totals-wrap {
            display: flex;
            justify-content: flex-end;
            margin-top: 16px;
        }
        table.totals {
            width: 280px;
            border-collapse: collapse;
        }
        table.totals td {
            padding: 6px 0;
            font-size: 11px;
        }
        table.totals td.label {
            color: #555;
            text-align: left;
        }
        table.totals td.value {
            text-align: right;
            font-variant-numeric: tabular-nums;
            color: #111;
        }
        table.totals tr.total-row td {
            border-top: 2px solid #000;
            font-size: 14px;
            font-weight: 800;
            color: #000;
            padding-top: 10px;
            margin-top: 4px;
        }

        /* Payment instructions */
        .payment-info {
            margin-top: 32px;
            padding: 14px 16px;
            background: #f5f5f5;
            border-left: 3px solid #000;
        }
        .payment-info .title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #000;
            margin-bottom: 6px;
        }
        .payment-info .text {
            font-size: 10px;
            color: #444;
            line-height: 1.7;
        }

        .footer-note {
            margin-top: 36px;
            padding-top: 14px;
            border-top: 1px solid #ddd;
            font-size: 8.5px;
            color: #999;
            text-align: center;
            line-height: 1.5;
        }
        .thank-you {
            text-align: center;
            font-size: 11px;
            font-weight: 600;
            color: #000;
            margin-top: 20px;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>
<div class="page">

    {{-- Header --}}
    <div class="header">
        <div class="header-left">
            <div class="company-name">{{ $company['nama_perusahaan'] }}</div>
            <div class="company-legal">{{ $company['nama_legal'] }}</div>
            @if($company['alamat'])
            <div class="company-detail">
                {{ $company['alamat'] }}<br>
                @if($company['telp'])Telp: {{ $company['telp'] }}@endif
                @if($company['email']) &middot; {{ $company['email'] }}@endif
                @if($company['npwp'])<br>NPWP: {{ $company['npwp'] }}@endif
            </div>
            @endif
        </div>
        <div class="header-right">
            <div class="doc-title">Invoice</div>
            <div class="doc-no">{{ $invoice->no_invoice }}</div>
        </div>
    </div>

    {{-- Meta --}}
    <div class="meta-row">
        <div class="bill-to">
            <div class="label">Ditagihkan Kepada</div>
            <div class="name">{{ $invoice->booking->customer->perusahaan ?: $invoice->booking->customer->nama }}</div>
            @if($invoice->booking->customer->alamat)
            <div class="detail">{{ $invoice->booking->customer->alamat }}</div>
            @endif
            <div class="detail">
                @if($invoice->booking->customer->telp)Telp: {{ $invoice->booking->customer->telp }}@endif
            </div>
        </div>
        <div class="invoice-meta">
            <table>
                <tr>
                    <td class="label">Tanggal</td>
                    <td class="value">{{ $invoice->created_at?->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Jatuh Tempo</td>
                    <td class="value">{{ $invoice->due_date?->format('d M Y') ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Booking</td>
                    <td class="value">{{ $invoice->booking->no_booking }}</td>
                </tr>
                <tr>
                    <td class="label">Status</td>
                    <td class="value">
                        @php
                            $statusLabel = match($invoice->status) {
                                'paid' => 'LUNAS',
                                'sent' => 'TERKIRIM',
                                'cancelled' => 'BATAL',
                                default => 'DRAFT'
                            };
                        @endphp
                        <span class="status-badge">{{ $statusLabel }}</span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Items --}}
    <table class="items">
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th class="num">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @php
                $booking = $invoice->booking;
                $unitDesc = '';
                if ($booking && $booking->unit) {
                    $unitDesc = $booking->unit->merk . ' ' . ($booking->unit->tipe ?? '') . ' (' . $booking->unit->nopol . ')';
                }
            @endphp
            <tr>
                <td>
                    <div class="item-name">Sewa Kendaraan</div>
                    <div class="item-sub">
                        @if($unitDesc){{ $unitDesc }} &middot; @endif
                        @if($booking){{ $booking->durasi_hari }} hari &middot; {{ $booking->tgl_mulai?->format('d M Y') }} - {{ $booking->tgl_selesai?->format('d M Y') }}@endif
                    </div>
                </td>
                <td class="num">Rp{{ number_format($invoice->dpp, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>
                    <div class="item-name">PPN ({{ $invoice->ppn_rate }}%)</div>
                </td>
                <td class="num">Rp{{ number_format($invoice->ppn_amount, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Totals --}}
    <div class="totals-wrap">
        <table class="totals">
            <tr>
                <td class="label">Subtotal (DPP)</td>
                <td class="value">Rp{{ number_format($invoice->dpp, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">PPN ({{ $invoice->ppn_rate }}%)</td>
                <td class="value">Rp{{ number_format($invoice->ppn_amount, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td class="label">TOTAL TAGIHAN</td>
                <td class="value">Rp{{ number_format($invoice->total, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    {{-- Payment instructions --}}
    <div class="payment-info">
        <div class="title">Instruksi Pembayaran</div>
        <div class="text">
            Mohon lakukan pembayaran sebelum tanggal jatuh tempo.
            Pembayaran dapat ditransfer ke rekening {{ $company['nama_legal'] }}
            dan bukti pembayaran dapat dikirim via WhatsApp atau email
            @if($company['email'])({{ $company['email'] }})@endif.
        </div>
    </div>

    <div class="thank-you">Terima kasih atas kepercayaan Anda kepada {{ $company['nama_perusahaan'] }}.</div>

    <div class="footer-note">
        {{ $company['nama_legal'] }} &middot; Invoice No. {{ $invoice->no_invoice }}
        &middot; Dicetak: {{ now()->format('d M Y H:i') }}
    </div>

</div>
</body>
</html>
