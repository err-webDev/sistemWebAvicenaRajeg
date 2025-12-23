<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Pengawas - Per Guru</title>
    <style>
        @page { size: A4; margin: 20mm 15mm 15mm 15mm; }
        * { font-family: 'Inter', 'Segoe UI', Tahoma, sans-serif; box-sizing: border-box; -webkit-print-color-adjust: exact; }
        body { color: #1e293b; font-size: 11px; padding: 0; margin: 0; width: 100%; line-height: 1.3; }
        .page-break { page-break-after: always; display: block; clear: both; }

        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { font-size: 16px; font-weight: 800; margin: 0; text-transform: uppercase; letter-spacing: 0.5px; }
        .header p { font-size: 12px; margin: 2px 0; }

        .teacher-info { margin-bottom: 15px; font-size: 12px; font-weight: bold; background: #f8fafc; padding: 8px 10px; border: 1px solid #000; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { padding: 6px 5px; text-align: left; border: 1px solid #000; vertical-align: middle; }
        th { background-color: #e2e8f0; text-align: center; font-weight: 700; font-size: 10px; text-transform: uppercase; }
        .center { text-align: center; }

        .footer-signature { margin-top: 30px; float: right; width: 250px; text-align: center; page-break-inside: avoid; }
        @media print { thead { display: table-header-group; } tr { page-break-inside: avoid; break-inside: avoid; } }
    </style>
</head>
<body onload="window.print()">

    @foreach($groupedJadwal as $guruId => $items)
        @php
            $examGroups = $items->groupBy('jenis_ujian');
            $totalGroups = $examGroups->count();
            $iteration = 0;
        @endphp

        @foreach($examGroups as $jenisUjian => $subItems)
            @php
                $firstItem = $subItems->first();
                $guru = $firstItem->guru;
                $iteration++;
                $isLastPage = ($loop->parent->last && $iteration == $totalGroups);

                // LOGIKA JUDUL FORMAL
                $judulUjian = ($jenisUjian == 'UTS') ? 'PENILAIAN TENGAH SEMESTER' : 
                             (($jenisUjian == 'UAS') ? 'PENILAIAN AKHIR SEMESTER' : 'UJIAN SEKOLAH');
            @endphp

            <div class="{{ !$isLastPage ? 'page-break' : '' }}">
                
                <div class="header">
                    <h1>JADWAL TUGAS PENGAWAS {{ $judulUjian }}</h1>
                    <p>SMK AVICENA - TAHUN PELAJARAN {{ now()->year }}</p>
                </div>

                <div class="teacher-info">
                    Nama Pengawas: {{ $guru->nama_guru ?? $guru->nama_lengkap ?? 'Nama Tidak Ditemukan' }}
                </div>

                <table>
                    <thead>
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 20%">Hari/Tanggal</th>
                            <th style="width: 15%">Waktu</th>
                            <th style="width: 25%">Mata Pelajaran</th>
                            <th style="width: 15%">Kelas</th>
                            <th style="width: 20%">Ruangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subItems as $index => $jadwal)
                        <tr>
                            <td class="center">{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($jadwal->tanggal_ujian)->locale('id')->isoFormat('dddd, DD MMM Y') }}</td>
                            <td class="center">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</td>
                            <td>{{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td class="center" style="font-weight: 600;">{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                            <td class="center">{{ $jadwal->ruangan->kode_ruangan ?? $jadwal->ruangan->nama_ruangan ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="footer-signature">
                    <p>Jakarta, {{ now()->locale('id')->isoFormat('D MMMM Y') }}</p>
                    <p style="margin-bottom: 60px;">Kepala Sekolah / Ketua Panitia</p>
                    <p style="font-weight: 600; text-decoration: underline;">( ........................................... )</p>
                </div>
            </div>
        @endforeach
    @endforeach

</body>
</html>