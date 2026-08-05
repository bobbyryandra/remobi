<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pembayaran - {{ $booking->no_booking }}</title>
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
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #000;
        }
        .header-right .doc-no {
            font-size: 10px;
            color: #555;
            margin-top: 4px;
            font-family: 'Courier New', monospace;
        }

        /* Section title */
        .section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #000;
            border-bottom: 1px solid #ccc;
            padding-bottom: 4px;
            margin: 22px 0 12px;
        }

        /* Parties grid */
        .parties {
            display: flex;
            gap: 30px;
            margin-bottom: 6px;
        }
        .party { flex: 1; }
        .party-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: #888;
            margin-bottom: 4px;
        }
        .party-value {
            font-size: 11px;
            color: #111;
            line-height: 1.6;
        }
        .party-value strong { font-weight: 700; }

        /* Info table */
        table.info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        table.info-table td {
            padding: 5px 0;
            vertical-align: top;
            font-size: 11px;
        }
        table.info-table td.label {
            width: 160px;
            color: #666;
            font-weight: 500;
        }
        table.info-table td.value {
            color: #111;
            font-weight: 500;
        }

        /* Schedule table */
        table.schedule {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.schedule th {
            background: #000;
            color: #fff;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 6px;
            text-align: left;
        }
        table.schedule th.num, table.schedule td.num {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }
        table.schedule th.center, table.schedule td.center {
            text-align: center;
        }
        table.schedule td {
            padding: 7px 6px;
            border-bottom: 1px solid #e5e5e5;
            font-size: 10.5px;
        }
        table.schedule tr.total-row td {
            border-top: 2px solid #000;
            border-bottom: none;
            font-weight: 800;
            font-size: 12px;
            padding-top: 10px;
        }

        /* Status pill (inline for PDF) */
        .pill {
            display: inline-block;
            font-size: 8.5px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 2px 7px;
            border-radius: 9px;
            letter-spacing: 0.3px;
        }
        .pill-paid { background: #000; color: #fff; }
        .pill-draft { background: #f0f0f0; color: #555; }
        .pill-sent { background: #e0e0e0; color: #333; }
        .pill-overdue { background: #000; color: #fff; border: 1px solid #cc0000; }

        /* Signature */
        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            page-break-inside: avoid;
        }
        .sig-block {
            width: 45%;
            text-align: center;
        }
        .sig-block .role {
            font-size: 10px;
            color: #555;
            margin-bottom: 55px;
        }
        .sig-block .line {
            border-top: 1px solid #000;
            margin: 0 20px;
            padding-top: 6px;
        }
        .sig-block .name {
            font-size: 11px;
            font-weight: 700;
            color: #000;
        }
        .sig-block .sub {
            font-size: 9px;
            color: #777;
            margin-top: 2px;
        }

        .footer-note {
            margin-top: 40px;
            padding-top: 14px;
            border-top: 1px solid #ddd;
            font-size: 8.5px;
            color: #999;
            text-align: center;
            line-height: 1.5;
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
            <div class="doc-title">Jadwal Pembayaran</div>
            <div class="doc-no">{{ $booking->no_booking }}</div>
        </div>
    </div>

    {{-- Parties --}}
    <div class="parties">
        <div class="party">
            <div class="party-label">Pemberi Sewa</div>
            <div class="party-value">
                <strong>{{ $company['nama_legal'] }}</strong><br>
                @if($company['alamat']){{ $company['alamat'] }}<br>@endif
                @if($company['npwp'])NPWP: {{ $company['npwp'] }}@endif
            </div>
        </div>
        <div class="party">
            <div class="party-label">Penyewa (Korporat)</div>
            <div class="party-value">
                <strong>{{ $booking->customer->perusahaan ?: $booking->customer->nama }}</strong><br>
                {{ $booking->customer->nama }}<br>
                @if($booking->customer->alamat){{ $booking->customer->alamat }}<br>@endif
                @if($booking->customer->telp)Telp: {{ $booking->customer->telp }}@endif
            </div>
        </div>
    </div>

    {{-- Contract Info --}}
    <div class="section-title">Rincian Kontrak</div>
    <table class="info-table">
        <tr>
            <td class="label">No. Booking</td>
            <td class="value">: {{ $booking->no_booking }}</td>
        </tr>
        <tr>
            <td class="label">Kendaraan</td>
            <td class="value">: {{ $booking->unit->plat_nomor ?? '-' }} - {{ $booking->unit->merk ?? '' }} {{ $booking->unit->model ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">Masa Sewa</td>
            <td class="value">: {{ $booking->tgl_mulai?->format('d F Y') }} s/d {{ $booking->tgl_selesai?->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Durasi</td>
            <td class="value">: {{ $booking->durasi_hari }} hari (1 tahun)</td>
        </tr>
        <tr>
            <td class="label">Siklus Billing</td>
            <td class="value">: {{ ucfirst($booking->billing_cycle ?? 'monthly') }} - Tanggal {{ $booking->billing_day ?? 1 }} setiap periode</td>
        </tr>
        <tr>
            <td class="label">Nilai Kontrak</td>
            <td class="value">: <strong>Rp{{ number_format($booking->total, 0, ',', '.') }}</strong> (termasuk PPN {{ $booking->ppn_rate ?? 11 }}%)</td>
        </tr>
    </table>

    {{-- Payment Schedule --}}
    <div class="section-title">Jadwal Invoice & Pembayaran</div>
    <table class="schedule">
        <thead>
            <tr>
                <th class="center" style="width:30px;">No.</th>
                <th>No. Invoice</th>
                <th>Periode</th>
                <th>Jatuh Tempo</th>
                <th class="num">DPP</th>
                <th class="num">PPN</th>
                <th class="num">Total</th>
                <th class="center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $i => $inv)
                @php
                    $pillClass = match($inv->status) {
                        'paid' => 'pill-paid',
                        'sent' => 'pill-sent',
                        'overdue' => 'pill-overdue',
                        default => 'pill-draft'
                    };
                    $statusLabel = match($inv->status) {
                        'draft' => 'Draft',
                        'sent' => 'Terkirim',
                        'paid' => 'Lunas',
                        'overdue' => 'Telat',
                        'cancelled' => 'Batal',
                        default => ucfirst($inv->status)
                    };
                @endphp
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td style="font-family:'Courier New',monospace;font-size:9.5px;">{{ $inv->no_invoice }}</td>
                    <td>{{ $inv->due_date?->format('M Y') }}</td>
                    <td>{{ $inv->due_date?->format('d M Y') }}</td>
                    <td class="num">Rp{{ number_format($inv->dpp, 0, ',', '.') }}</td>
                    <td class="num">Rp{{ number_format($inv->ppn_amount, 0, ',', '.') }}</td>
                    <td class="num"><strong>Rp{{ number_format($inv->total, 0, ',', '.') }}</strong></td>
                    <td class="center"><span class="pill {{ $pillClass }}">{{ $statusLabel }}</span></td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            @php
                $totalDpp = $invoices->sum('dpp');
                $totalPpn = $invoices->sum('ppn_amount');
                $totalAmount = $invoices->sum('total');
            @endphp
            <tr class="total-row">
                <td colspan="4" style="text-align:right;">TOTAL ({{ $invoices->count() }} invoice)</td>
                <td class="num">Rp{{ number_format($totalDpp, 0, ',', '.') }}</td>
                <td class="num">Rp{{ number_format($totalPpn, 0, ',', '.') }}</td>
                <td class="num">Rp{{ number_format($totalAmount, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    {{-- Note --}}
    <div style="margin-top:20px;padding:12px;background:#f7f7f7;border-left:3px solid #000;font-size:10px;color:#333;line-height:1.6;">
        <strong>Catatan:</strong> Pembayaran dilakukan setiap bulan sesuai tanggal jatuh tempo di atas.
        Keterlambatan lebih dari 30 hari dapat menyebabkan status pelanggan ditandai sebagai berisiko.
        Hubungi kami untuk informasi metode pembayaran.
    </div>

    {{-- Signature --}}
    <div class="signature">
        <div class="sig-block">
            <div class="role">Penyewa,</div>
            <div class="line">
                <div class="name">{{ $booking->customer->perusahaan ?: $booking->customer->nama }}</div>
                <div class="sub">{{ $booking->customer->nama }}</div>
            </div>
        </div>
        <div class="sig-block">
            <div class="role">Pemberi Sewa,</div>
            <div class="line">
                <div class="name">{{ $company['nama_legal'] }}</div>
                <div class="sub">{{ $company['nama_perusahaan'] }}</div>
            </div>
        </div>
    </div>

    <div class="footer-note">
        Dokumen ini diterbitkan secara elektronik oleh sistem {{ $company['nama_perusahaan'] }} &middot;
        Kontrak No. {{ $booking->no_booking }} &middot; Dicetak: {{ now()->format('d M Y H:i') }}
    </div>

</div>
</body>
</html>
