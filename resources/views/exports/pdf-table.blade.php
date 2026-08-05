{{-- Shared PDF export template (monochrome A4, kontrak.blade.php style) --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $title }}</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        font-size: 11px;
        color: #111;
        line-height: 1.5;
    }
    .page { padding: 40px 35px; max-width: 1000px; margin: 0 auto; }

    /* Header — copied from kontrak.blade.php */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 3px solid #000;
        padding-bottom: 18px;
        margin-bottom: 22px;
    }
    .header-left .company-name {
        font-size: 20px; font-weight: 800; letter-spacing: -0.5px;
        line-height: 1.1; color: #000;
    }
    .header-left .company-legal { font-size: 10px; color: #555; margin-top: 3px; }
    .header-left .company-detail { font-size: 9px; color: #666; margin-top: 6px; line-height: 1.5; }
    .header-right { text-align: right; }
    .header-right .doc-title {
        font-size: 18px; font-weight: 800; letter-spacing: 1px;
        text-transform: uppercase; color: #000;
    }
    .header-right .doc-meta { font-size: 9px; color: #555; margin-top: 4px; }

    /* Table — copied from kontrak pricing table style */
    table.report { width: 100%; border-collapse: collapse; margin-top: 6px; }
    table.report th {
        background: #000; color: #fff; font-size: 9px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.5px; padding: 7px 8px;
        text-align: left;
    }
    table.report th.num { text-align: right; }
    table.report td {
        padding: 5px 8px; border-bottom: 1px solid #e5e5e5; font-size: 10px; color: #111;
    }
    table.report td.num { text-align: right; font-variant-numeric: tabular-nums; }

    .footer-note {
        margin-top: 24px; padding-top: 12px; border-top: 1px solid #ddd;
        font-size: 8.5px; color: #999; text-align: center; line-height: 1.5;
    }
</style>
</head>
<body>
<div class="page">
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
            <div class="doc-title">{{ $title }}</div>
            <div class="doc-meta">{{ now()->format('d M Y H:i') }} &middot; {{ count($rows) }} record</div>
        </div>
    </div>

    <table class="report">
        <thead>
            <tr>
                @foreach($headers as $h)
                    <th @class([in_array($loop->index, [6,7,8,9,10,11]) ? 'num' : ''])>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
            <tr>
                @foreach($row as $i => $cell)
                    @php
                        $isNum = is_numeric($cell) && in_array($i, [6,7,8,9,10,11]);
                    @endphp
                    <td @class([$isNum ? 'num' : ''])>{{ $isNum ? 'Rp' . number_format((float)$cell, 0, ',', '.') : $cell }}</td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer-note">
        Dokumen ini diterbitkan secara elektronik oleh sistem {{ $company['nama_perusahaan'] }} &middot;
        Dicetak: {{ now()->format('d M Y H:i') }}
    </div>
</div>
</body>
</html>
