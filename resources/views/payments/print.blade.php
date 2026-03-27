<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi Pembayaran - KOSTKU</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; padding: 20px; color: #333; }
        
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 24px; color: #2c3e50; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 12px; color: #555; }
        
        .title-section { text-align: center; margin-bottom: 30px; }
        .title { font-size: 20px; font-weight: bold; text-decoration: underline; text-transform: uppercase; letter-spacing: 2px; }
        .subtitle { font-size: 12px; color: #777; margin-top: 5px; }

        .content-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .content-table td { padding: 10px 5px; vertical-align: top; font-size: 14px; }
        .label { width: 35%; font-weight: bold; color: #444; }
        .separator { width: 2%; }
        .value { width: 63%; border-bottom: 1px dotted #ccc; }
        
        /* KOTAK NOMINAL */
        .box-amount {
            background-color: #eef2f3;
            border: 2px solid #2c3e50;
            padding: 15px;
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            color: #2c3e50;
            margin: 20px 0;
            border-radius: 5px;
        }

        /* BAGIAN STEMPEL (PENGGANTI TTD) */
        .footer { margin-top: 40px; width: 100%; position: relative; height: 150px; }
        
        .stamp-container {
            float: right;
            width: 200px;
            text-align: center;
            position: relative;
        }

        .stamp-box {
            border: 3px solid #d32f2f; /* Merah Stamp */
            color: #d32f2f;
            padding: 10px;
            border-radius: 10px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
            transform: rotate(-8deg); /* Miring dikit biar kayak stempel asli */
            opacity: 0.8;
        }

        .stamp-text { font-size: 24px; margin: 0; border-bottom: 2px solid #d32f2f; display: inline-block; padding-bottom: 2px; }
        .stamp-sub { font-size: 10px; margin-top: 5px; letter-spacing: 1px; }
        .stamp-date { font-size: 12px; margin-top: 5px; font-weight: normal; }

        .generated-info {
            position: absolute;
            bottom: 0;
            left: 0;
            font-size: 9px;
            color: #aaa;
            font-style: italic;
        }

        .security-code {
            font-family: 'Courier New', monospace;
            background: #eee;
            padding: 2px 5px;
            border-radius: 3px;
        }

    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <h1>KOSTKU RESIDENCE</h1>
        <p>Jl. Merdeka No. 45, Jakarta Selatan</p>
        <p>WhatsApp: 0812-3456-7890</p>
    </div>

    <div class="title-section">
        <div class="title">BUKTI PEMBAYARAN SAH</div>
        <div class="subtitle">No. Referensi: #INV-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</div>
    </div>

    {{-- ISI DATA --}}
    <table class="content-table">
        <tr>
            <td class="label">Diterima Dari</td>
            <td class="separator">:</td>
            <td class="value">{{ $payment->tenant->name ?? 'Penghuni (Data Terhapus)' }}</td>
        </tr>
        <tr>
            <td class="label">Untuk Kamar</td>
            <td class="separator">:</td>
            <td class="value">
                @if(optional($payment->tenant)->room)
                    Kamar {{ $payment->tenant->room->number }}
                @else
                    Ex-Kamar
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">Keterangan</td>
            <td class="separator">:</td>
            <td class="value">Pembayaran Sewa Bulan <strong>{{ $payment->month }}</strong></td>
        </tr>
        <tr>
            <td class="label">Tanggal Transaksi</td>
            <td class="separator">:</td>
            <td class="value">{{ \Carbon\Carbon::parse($payment->paid_at)->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    {{-- KOTAK NOMINAL --}}
    <div class="box-amount">
        Rp {{ number_format($payment->amount, 0, ',', '.') }}
    </div>

    {{-- FOOTER DENGAN STEMPEL --}}
    <div class="footer">
        
        {{-- STEMPEL LUNAS (PENGGANTI TTD) --}}
        <div class="stamp-container">
            <div class="stamp-box">
                <div class="stamp-text">LUNAS</div>
                <div class="stamp-sub">VERIFIED BY SYSTEM</div>
                <div class="stamp-date">
                    {{ \Carbon\Carbon::parse($payment->paid_at)->format('d/m/Y') }}
                </div>
            </div>
        </div>

        {{-- VALIDASI SISTEM --}}
        <div class="generated-info">
            <p>Dicetak otomatis oleh Sistem KostKu pada {{ now()->translatedFormat('d F Y H:i') }}</p>
            <p>Validasi ID: <span class="security-code">{{ md5($payment->id . $payment->created_at) }}</span></p>
        </div>
    </div>

</body>
</html>