<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>LHP - {{ $record->document_no }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }
        .header-table {
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .logo-bptph {
            width: 80px;
        }
        .logo-katalis {
            width: 120px;
        }
        .header-text {
            text-align: center;
        }
        .header-text h1 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
        }
        .header-text h2 {
            margin: 0;
            font-size: 14px;
            text-transform: uppercase;
        }
        .header-text p {
            margin: 0;
            font-size: 10px;
        }
        .title {
            text-align: center;
            text-decoration: underline;
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            margin-bottom: 30px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 3px 0;
            vertical-align: top;
        }
        .label {
            width: 150px;
        }
        .result-box {
            border: 1px solid #000;
            padding: 15px;
            min-height: 150px;
            margin-bottom: 30px;
        }
        .footer-table {
            width: 100%;
            margin-top: 50px;
        }
        .signature-space {
            height: 80px;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td width="15%">
                <img src="{{ public_path('images/logo-bptphjawabarat.png') }}" class="logo-bptph">
            </td>
            <td class="header-text" width="70%">
                <p>PEMERINTAH PROVINSI JAWA BARAT</p>
                <h1>DINAS TANAMAN PANGAN DAN HORTIKULTURA</h1>
                <h2>UPTD BALAI PERLINDUNGAN TANAMAN PANGAN DAN HORTIKULTURA</h2>
                <p>Jalan Regional No. 1, Bandung | Telp: (022) 1234567 | Website: katalis.jabarprov.go.id</p>
            </td>
            <td width="15%" style="text-align: right;">
                <img src="{{ public_path('images/logo-katalis.png') }}" class="logo-katalis">
            </td>
        </tr>
    </table>

    <div class="title">LAPORAN HASIL PENGUJIAN (LHP)</div>
    <div class="subtitle">Nomor: {{ $record->document_no }} / LAB-KATALIS / {{ date('Y') }}</div>

    <table class="info-table">
        <tr>
            <td class="label">Nama Pelanggan</td>
            <td>: {{ $record->customer->name }}</td>
        </tr>
        <tr>
            <td class="label">Jenis Pengujian</td>
            <td>: {{ $record->type }}</td>
        </tr>
        <tr>
            <td class="label">Nama Sampel</td>
            <td>: {{ $record->sample_name }}</td>
        </tr>
        <tr>
            <td class="label">Berat/Volume Sampel</td>
            <td>: {{ $record->size }} {{ $record->unit }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Pengujian</td>
            <td>: {{ \Carbon\Carbon::parse($record->test_date)->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    <div style="font-weight: bold; margin-bottom: 5px;">HASIL ANALISIS:</div>
    <div class="result-box">
        {!! nl2br(e($record->result_description)) !!}
    </div>

    <table class="footer-table">
        <tr>
            <td width="60%"></td>
            <td class="text-right">
                <p>Bandung, {{ date('d F Y') }}</p>
                <p>Mengetahui,</p>
                <p><strong>{{ $record->lab_head_name }}</strong></p>
                <div class="signature-space"></div>
                <p><u>(........................................)</u></p>
                <p>NIP. ..................................</p>
            </td>
        </tr>
    </table>

</body>
</html>
