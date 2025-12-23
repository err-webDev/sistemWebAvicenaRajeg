<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Ujian - Rekapitulasi Full</title>
    <style>
        @page { size: A4; margin: 15mm 15mm 15mm 15mm; }
        * { font-family: 'Inter', 'Segoe UI', Tahoma, sans-serif; box-sizing: border-box; -webkit-print-color-adjust: exact; }
        body { font-size: 11px; color: #1e293b; line-height: 1.3; }
        .page-break { page-break-after: always; display: block; clear: both; }

        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { font-size: 16px; font-weight: 800; margin: 0; text-transform: uppercase; letter-spacing: 0.5px; }
        .header p { font-size: 12px; margin: 3px 0; font-weight: 500; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px 5px; text-align: left; vertical-align: middle; }
        th { background-color: #e2e8f0; font-weight: 700; text-align: center; text-transform: uppercase; font-size: 10px; }
        
        .footer-signature { margin-top: 30px; float: right; width: 250px; text-align: center; page-break-inside: avoid; break-inside: avoid; }
        .center { text-align: center; } .bold { font-weight: 600; }
        @media print { thead { display: table-header-group; } tr { page-break-inside: avoid; break-inside: avoid; } }
    </style>
</head>
<body onload="window.print()">

    @php
        $rekapGroups = $jadwals->groupBy('jenis_ujian');
    @endphp

    @foreach($rekapGroups as $jenisUjian => $subJadwals)
        @php
             // LOGIKA JUDUL FORMAL
             $judulUjian = ($jenisUjian == 'UTS') ? 'PENILAIAN TENGAH SEMESTER' : 
                          (($jenisUjian == 'UAS') ? 'PENILAIAN AKHIR SEMESTER' : 'UJIAN SEKOLAH');
        @endphp
    
    <div class="{{ !$loop->last ? 'page-break' : '' }}">
        
        <div class="header">
            <h1>REKAPITULASI JADWAL PENGAWAS {{ $judulUjian }}</h1>
            <p>SMK AVICENA - TAHUN PELAJARAN {{ now()->year }}/{{ now()->addYear()->year }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 18%">Hari/Tanggal</th>
                    <th style="width: 12%">Waktu</th>
                    <th style="width: 25%">Mata Pelajaran</th>
                    <th style="width: 10%">Kelas</th>
                    <th style="width: 20%">Pengawas</th>
                    <th style="width: 10%">Ruang</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subJadwals as $index => $jadwal)
                    <tr>
                        <td class="center">{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($jadwal->tanggal_ujian)->locale('id')->isoFormat('dddd, D MMMM Y') }}</td>
                        <td class="center">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</td>
                        <td class="bold">{{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}</td>
                        <td class="center">{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $jadwal->guru->nama_guru ?? $jadwal->guru->nama_lengkap ?? 'Belum ditentukan' }}</td>
                        <td class="center">{{ $jadwal->ruangan->kode_ruangan ?? $jadwal->ruangan->nama_ruangan ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer-signature">
            <p>Jakarta, {{ now()->locale('id')->isoFormat('D MMMM Y') }}</p>
            <p style="margin-bottom: 60px;">Kepala Sekolah / Ketua Panitia</p>
            <p class="bold" style="text-decoration: underline;">( ........................................... )</p>
        </div>

    </div>
    @endforeach

</body>
</html> 