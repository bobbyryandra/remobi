{{-- Shared Excel export template (HTML table .xls trick) --}}
{{-- CSS copied from kontrak.blade.php monochrome style --}}
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }
    body { font-size: 11px; color: #000; line-height: 1.5; }
    .page { padding: 30px; }
    .company-name { font-size: 18px; font-weight: 800; color: #000; }
    .company-legal { font-size: 10px; color: #555; }
    .company-detail { font-size: 9px; color: #666; margin-top: 4px; }
    .doc-title { font-size: 16px; font-weight: 800; text-transform: uppercase; color: #000; border-bottom: 3px solid #000; padding-bottom: 10px; margin: 18px 0 14px; }
    .meta { font-size: 9px; color: #888; margin-bottom: 10px; }
    table.report { width: 100%; border-collapse: collapse; }
    table.report th { background: #000; color: #fff; font-size: 10px; font-weight: 700; text-transform: uppercase; padding: 7px 8px; text-align: left; border: 1px solid #000; }
    table.report td { padding: 5px 8px; border: 1px solid #d0d0d0; font-size: 11px; color: #111; }
    table.report tr:nth-child(even) td { background: #f7f7f7; }
    .num { text-align: right; font-variant-numeric: tabular-nums; mso-number-format: "#,##0"; }
</style>
</head>
<body>
<div class="page">
    <div class="company-name">{{ $company['nama_perusahaan'] }}</div>
    <div class="company-legal">{{ $company['nama_legal'] }}</div>
    @if($company['alamat'])
    <div class="company-detail">{{ $company['alamat'] }}@if($company['telp']) &middot; Telp: {{ $company['telp'] }}@endif</div>
    @endif

    <div class="doc-title">{{ $title }}</div>
    <div class="meta">Dicetak: {{ now()->format('d M Y H:i') }} &middot; {{ count($rows) }} record</div>

    <table class="report">
        <thead>
            <tr>
                @foreach($headers as $h)
                    <th>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
            <tr>
                @foreach($row as $i => $cell)
                    @php
                        $isNumeric = is_numeric($cell) && in_array($i, [6,7,8,9,10,11]);
                    @endphp
                    <td class="{{ $isNumeric ? 'num' : '' }}">{{ $isNumeric ? number_format((float)$cell, 0, ',', '.') : $cell }}</td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
