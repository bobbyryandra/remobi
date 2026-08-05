<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penawaran Harga - {{ $quotation->no_quotation }}</title>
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
        .party {
            flex: 1;
        }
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

        /* Pricing breakdown */
        table.pricing {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.pricing th {
            background: #000;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 10px;
            text-align: left;
        }
        table.pricing th.num, table.pricing td.num {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }
        table.pricing td {
            padding: 7px 10px;
            border-bottom: 1px solid #e5e5e5;
            font-size: 11px;
        }
        table.pricing tr.discount-row td {
            color: #999;
        }
        table.pricing tr.total-row td {
            border-top: 2px solid #000;
            border-bottom: none;
            font-weight: 800;
            font-size: 13px;
            padding-top: 10px;
        }

        /* Terms */
        ol.terms {
            padding-left: 18px;
            margin-top: 6px;
        }
        ol.terms li {
            margin-bottom: 7px;
            font-size: 10.5px;
            line-height: 1.6;
            color: #222;
            text-align: justify;
        }
        .terms-note {
            font-size: 10.5px;
            line-height: 1.6;
            color: #222;
            margin-top: 6px;
            white-space: pre-line;
        }

        /* Validity highlight box */
        .validity-box {
            border: 1px solid #000;
            padding: 10px 14px;
            margin-top: 14px;
            font-size: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .validity-box .label {
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #000;
        }
        .validity-box .date {
            font-weight: 700;
            color: #000;
            font-size: 11px;
        }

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
            <div class="doc-title">Penawaran Harga</div>
            <div class="doc-no">{{ $quotation->no_quotation }}</div>
        </div>
    </div>

    {{-- Parties --}}
    <div class="parties">
        <div class="party">
            <div class="party-label">Dari (Pemberi Penawaran)</div>
            <div class="party-value">
                <strong>{{ $company['nama_legal'] }}</strong><br>
                @if($company['alamat']){{ $company['alamat'] }}<br>@endif
                @if($company['telp'])Telp: {{ $company['telp'] }}@endif
                @if($company['email']) &middot; {{ $company['email'] }}@endif
            </div>
        </div>
        <div class="party">
            <div class="party-label">Kepada (Calon Penyewa)</div>
            <div class="party-value">
                <strong>{{ $quotation->perusahaan ?: ($quotation->nama_customer ?: ($quotation->customer?->nama ?: '-')) }}</strong><br>
                @if($quotation->nama_customer && $quotation->perusahaan)
                    a.n. {{ $quotation->nama_customer }}<br>
                @endif
                @if($quotation->telp_customer)Telp: {{ $quotation->telp_customer }}@endif
                @if($quotation->email_customer)<br>Email: {{ $quotation->email_customer }}@endif
            </div>
        </div>
    </div>

    {{-- Vehicle Info --}}
    <div class="section-title">Rincian Kendaraan</div>
    <table class="info-table">
        <tr>
            <td class="label">Kendaraan</td>
            <td class="value">: {{ $quotation->nama_unit ?: trim(($quotation->unit?->merk ?? '') . ' ' . ($quotation->unit?->model ?? '')) ?: '-' }}</td>
        </tr>
        @if($quotation->plat_nomor || $quotation->unit?->plat_nomor)
        <tr>
            <td class="label">Plat Nomor</td>
            <td class="value">: {{ $quotation->plat_nomor ?: $quotation->unit?->plat_nomor }}</td>
        </tr>
        @endif
    </table>

    {{-- Rental Period --}}
    <div class="section-title">Periode Sewa</div>
    <table class="info-table">
        <tr>
            <td class="label">Tanggal Mulai</td>
            <td class="value">: {{ $quotation->tgl_mulai?->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Selesai</td>
            <td class="value">: {{ $quotation->tgl_selesai?->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Durasi</td>
            <td class="value">: {{ $quotation->durasi_hari }} hari</td>
        </tr>
        <tr>
            <td class="label">Tipe Sewa</td>
            <td class="value">: {{ $quotation->tipe === 'long_term' ? 'Long Term' : 'Short Term' }}</td>
        </tr>
    </table>

    {{-- Pricing --}}
    <div class="section-title">Rincian Biaya</div>
    <table class="pricing">
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th class="num">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Tarif sewa ({{ $quotation->durasi_hari }} hari &times; Rp{{ number_format($quotation->tarif_per_hari, 0, ',', '.') }})</td>
                <td class="num">Rp{{ number_format($quotation->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($quotation->extra_charge > 0)
            <tr>
                <td>Biaya Tambahan{{ $quotation->extra_charge_desc ? ' (' . $quotation->extra_charge_desc . ')' : '' }}</td>
                <td class="num">Rp{{ number_format($quotation->extra_charge, 0, ',', '.') }}</td>
            </tr>
            @endif
            @if($quotation->discount > 0)
            <tr class="discount-row">
                <td>Diskon</td>
                <td class="num">- Rp{{ number_format($quotation->discount, 0, ',', '.') }}</td>
            </tr>
            @endif
            @if($quotation->ppn_amount > 0)
            <tr>
                <td>PPN ({{ $quotation->ppn_rate }}%)</td>
                <td class="num">Rp{{ number_format($quotation->ppn_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr class="total-row">
                <td>TOTAL</td>
                <td class="num">Rp{{ number_format($quotation->total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Validity --}}
    @if($quotation->valid_until)
    <div class="validity-box">
        <span class="label">Penawaran Berlaku Sampai</span>
        <span class="date">{{ $quotation->valid_until->format('d F Y') }}</span>
    </div>
    @endif

    {{-- Terms & Conditions --}}
    @if($quotation->syarat_ketentuan || $quotation->catatan)
    <div class="section-title">Syarat &amp; Ketentuan</div>
    @if($quotation->syarat_ketentuan)
        <div class="terms-note">{{ $quotation->syarat_ketentuan }}</div>
    @endif
    @if($quotation->catatan)
        <div class="terms-note" style="margin-top: 10px; color: #666; font-style: italic;">Catatan: {{ $quotation->catatan }}</div>
    @endif
    @endif

    {{-- Signature --}}
    <div class="signature">
        <div class="sig-block">
            <div class="role">Calon Penyewa,</div>
            <div class="line">
                <div class="name">{{ $quotation->nama_customer ?: ($quotation->customer?->nama ?: '') }}</div>
                <div class="sub">{{ $quotation->perusahaan ?: 'Pribadi' }}</div>
            </div>
        </div>
        <div class="sig-block">
            <div class="role">Hormat kami,</div>
            <div class="line">
                <div class="name">{{ $company['nama_legal'] }}</div>
                <div class="sub">{{ $company['nama_perusahaan'] }}</div>
            </div>
        </div>
    </div>

    <div class="footer-note">
        Dokumen ini diterbitkan secara elektronik oleh sistem {{ $company['nama_perusahaan'] }} &middot;
        Penawaran No. {{ $quotation->no_quotation }} &middot; Dicetak: {{ now()->format('d M Y H:i') }}
    </div>

</div>
</body>
</html>
