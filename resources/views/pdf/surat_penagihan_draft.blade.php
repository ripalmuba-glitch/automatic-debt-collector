<!DOCTYPE html>
<html>
<head>
    <title>Surat Penagihan Resmi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12pt; margin: 0; padding: 0; }
        .container { width: 80%; margin: 0 auto; padding: 30px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .header img { max-width: 150px; float: left; margin-right: 20px; }
        .header h1 { margin: 0; font-size: 18pt; }
        .details, .closing { margin-bottom: 20px; line-height: 1.5; }
        .details p { margin: 5px 0; }
        .content { margin-top: 30px; margin-bottom: 40px; }
        .signature-box { width: 300px; float: right; text-align: center; margin-top: 50px; }
        .signature-line { border-top: 1px solid #333; margin-top: 50px; }
        .clearfix::after { content: ""; clear: both; display: table; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header clearfix">
            <img src="{{ public_path('storage/logo/perusahaan_logo.png') }}" alt="Logo">
            <h1>ADC - Automatic Debt Collector</h1>
            <p>Jalan Digital No. 10, Jakarta | Telp: (021) 12345 | Email: admin@adc.com</p>
        </div>

        <div class="details">
            <p>Nomor Surat: ADC/PN/{{ date('Y') }}/{{ $utang->id }}</p>
            <p>Tanggal: {{ $tanggal_surat->format('d F Y') }}</p>
            <p>Perihal: **SURAT PERINGATAN PENAGIHAN UTANG**</p>
        </div>

        <div class="details">
            Kepada Yth. Bapak/Ibu:
            <p>**{{ $utang->debitur->nama }}**</p>
            <p>Nomor HP: {{ $utang->debitur->nomor_wa }}</p>
            <p>Di Tempat</p>
        </div>

        <div class="content">
            Dengan hormat,
            <p>Bersama surat ini, kami memberitahukan bahwa berdasarkan catatan kami, Anda memiliki kewajiban utang yang telah jatuh tempo:</p>

            <table border="1" cellspacing="0" cellpadding="10" style="width: 100%; margin: 15px 0;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="width: 50%;">Deskripsi Kewajiban</th>
                        <th>Jumlah Tagihan</th>
                        <th>Tanggal Jatuh Tempo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Pokok Utang</td>
                        <td>Rp{{ number_format($utang->jumlah_utang, 0, ',', '.') }}</td>
                        <td>{{ $utang->tanggal_jatuh_tempo->format('d F Y') }}</td>
                    </tr>
                </tbody>
            </table>

            <p>Adapun isi surat penagihan dan detail permintaan kami adalah sebagai berikut:</p>

            <div style="border: 1px dashed #ccc; padding: 15px; margin-top: 15px;">
                {!! nl2br($template_isi) !!}
            </div>

            <p>Mohon untuk segera menyelesaikan kewajiban tersebut dalam waktu maksimal 3 (tiga) hari kerja sejak tanggal surat ini diterima.</p>
        </div>

        <div class="closing">
            <p>Demikian surat penagihan ini kami sampaikan. Atas perhatian dan kerjasamanya, kami ucapkan terima kasih.</p>
        </div>

        <div class="signature-box clearfix">
            Hormat kami,
            <br><br><br><br>
            <img src="{{ public_path('storage/signatures/ttd_admin.png') }}" alt="Tanda Tangan" style="max-width: 120px;">
            <p class="signature-line">( Nama & Jabatan Administrator )</p>
        </div>
    </div>
</body>
</html>
