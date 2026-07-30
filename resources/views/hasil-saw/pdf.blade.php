<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hasil UKT</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        h2, h4 { text-align: center; margin: 2px 0; }
        .header-info { text-align: center; margin-bottom: 15px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px 8px; text-align: center; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-left { text-align: left; }
        .badge-lulus { color: green; font-weight: bold; }
        .badge-tidak { color: red; font-weight: bold; }

        /* Kop Surat */
        .kop-surat { width: 100%; margin-bottom: 10px; }
        .kop-surat td { border: none; padding: 0; vertical-align: middle; }
        .kop-logo { width: 70px; text-align: center; }
        .kop-logo img { width: 60px; height: 60px; object-fit: contain; }
        .kop-text { text-align: center; }
        .kop-garis { border-bottom: 2px solid #333 !important; margin-bottom: 10px; }

        /* DOMPDF support untuk layout footer */
        .footer { margin-top: 40px; width: 100%; }
        .footer td { border: none; padding: 0; }
    </style>
</head>
<body>

    {{-- Kop Surat dengan Logo --}}
    <table class="kop-surat">
        <tr>
            <td class="kop-logo">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="Logo Pasir Kujang">
                @endif
            </td>
            <td class="kop-text">
                <h2>Perguruan Silat Pasir Kujang</h2>
                <h4>Hasil Ujian Kenaikan Tingkat (UKT)</h4>
            </td>
            <td class="kop-logo"></td>
        </tr>
    </table>
    <table class="kop-surat kop-garis"><tr><td></td></tr></table>

    <div class="header-info">
        <strong>{{ $ujian->labelJenisKategori() }} — {{ $ujian->labelKategoriUsia() }}</strong><br>
        Periode: {{ $ujian->periodeUkt->nama_periode ?? '-' }} |
        Tanggal: {{ \Carbon\Carbon::parse($ujian->periodeUkt->tanggal_pelaksanaan ?? now())->translatedFormat('d F Y') }} |
        Ambang Batas: {{ number_format($ujian->ambang_batas, 4) }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="8%">Ranking</th>
                <th class="text-left">Nama Anggota</th>
                <th width="20%">Sabuk Diuji</th>
                <th width="22%">Nilai Preferensi (V)</th>
                <th width="18%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hasil as $item)
            <tr>
                <td>{{ $item->ranking }}</td>
                <td class="text-left">{{ $item->pesertaUjian->anggota->nama ?? '-' }}</td>
                <td>{{ ucfirst($item->pesertaUjian->anggota->sabuk_diuji ?? '-') }}</td>
                <td>{{ number_format($item->nilai_preferensi, 4) }}</td>
                <td class="{{ $item->keterangan == 'lulus' ? 'badge-lulus' : 'badge-tidak' }}">
                    {{ $item->keterangan == 'lulus' ? 'LULUS' : 'TIDAK LULUS' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Belum ada data hasil perhitungan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer">
        <tr>
            <td class="text-left" style="vertical-align: bottom;">
                Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }}
            </td>
            <td style="text-align: center; width: 40%;">
                Dewan Pelatih / Guru Besar<br><br><br><br><br>
                (____________________)
            </td>
        </tr>
    </table>
</body>
</html>