{{-- Report PDF template (monochrome A4, kontrak.blade.php style) --}}
{{-- Supports multiple sections of summary KPIs + data tables --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $reportTitle }}</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        font-size: 11px;
        color: #111;
        line-height: 1.5;
    }
    .page { padding: 45px 40px; max-width: 900px; margin: 0 auto; }

    /* Header — copied from kontrak.blade.php */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 3px solid #000;
        padding-bottom: 18px;
        margin-bottom: 24px;
    }
    .header-left .company-name {
        font-size: 22px; font-weight: 800; letter-spacing: -0.5px;
        line-height: 1.1; color: #000;
    }
    .header-left .company-legal { font-size: 10px; color: #555; margin-top: 3px; }
    .header-left .company-detail { font-size: 9px; color: #666; margin-top: 8px; line-height: 1.5; }
    .header-right { text-align: right; }
    .header-right .doc-title {
        font-size: 20px; font-weight: 800; letter-spacing: 1px;
        text-transform: uppercase; color: #000;
    }
    .header-right .doc-meta { font-size: 10px; color: #555; margin-top: 4px; font-family: 'Courier New', monospace; }

    /* Section title — copied from kontrak.blade.php */
    .section-title {
        font-size: 11px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.8px; color: #000;
        border-bottom: 1px solid #ccc; padding-bottom: 4px; margin: 22px 0 12px;
    }

    /* KPI summary grid */
    .kpi-grid { display: flex; gap: 16px; margin-bottom: 10px; }
    .kpi-box {
        flex: 1; border: 1px solid #ddd; padding: 12px 14px;
    }
    .kpi-box .label {
        font-size: 9px; font-weight: 700; text-transform: uppercase;
        color: #888; margin-bottom: 4px;
    }
    .kpi-box .value {
        font-size: 18px; font-weight: 800; color: #000; line-height: 1.2;
    }
    .kpi-box .sub { font-size: 9px; color: #999; margin-top: 2px; }

    /* Data table — copied from kontrak pricing table style */
    table.report { width: 100%; border-collapse: collapse; margin-top: 8px; }
    table.report th {
        background: #000; color: #fff; font-size: 10px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.5px; padding: 8px 10px; text-align: left;
    }
    table.report th.num { text-align: right; }
    table.report td {
        padding: 7px 10px; border-bottom: 1px solid #e5e5e5; font-size: 11px; color: #111;
    }
    table.report td.num {
        text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap;
    }
    table.report tr.total-row td {
        border-top: 2px solid #000; border-bottom: none;
        font-weight: 800; font-size: 12px; padding-top: 10px;
    }

    .footer-note {
        margin-top: 40px; padding-top: 14px; border-top: 1px solid #ddd;
        font-size: 8.5px; color: #999; text-align: center; line-height: 1.5;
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
            <div class="doc-title">{{ $reportTitle }}</div>
            <div class="doc-meta">Periode: {{ $periode }}</div>
        </div>
    </div>

    {{-- KPI Summary --}}
    @if(!empty($kpis))
    <div class="section-title">Ringkasan</div>
    <div class="kpi-grid">
        @foreach($kpis as $kpi)
        <div class="kpi-box">
            <div class="label">{{ $kpi['label'] }}</div>
            <div class="value">{{ $kpi['value'] }}</div>
            @if(!empty($kpi['sub']))<div class="sub">{{ $kpi['sub'] }}</div>@endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- Data Tables --}}
    @foreach($sections as $section)
    <div class="section-title">{{ $section['title'] }}</div>
    <table class="report">
        <thead>
            <tr>
                @foreach($section['headers'] as $h)
                    <th @class([$loop->last ? 'num' : ''])>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($section['rows'] as $row)
            <tr @class([!empty($row['_is_total']) ? 'total-row' : ''])>
                @foreach($row['cells'] as $i => $cell)
                    <td @class([$i === count($row['cells']) - 1 ? 'num' : ''])>{!! $cell !!}</td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>
    @endforeach

    <div class="footer-note">
        Dokumen ini diterbitkan secara elektronik oleh sistem {{ $company['nama_perusahaan'] }} &middot;
        Dicetak: {{ now()->format('d M Y H:i') }}
    </div>

</div>
</body>
</html>
