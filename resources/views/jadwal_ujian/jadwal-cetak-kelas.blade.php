<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Ujian - Per Kelas</title>
    <style>
        /* 1. SETUP KERTAS A4 */
        @page { size: A4; margin: 20mm 15mm 15mm 15mm; }
        
        /* 2. RESET STANDARD */
        * { font-family: 'Inter', 'Segoe UI', Tahoma, sans-serif; box-sizing: border-box; -webkit-print-color-adjust: exact; }
        body { color: #1e293b; font-size: 11px; padding: 0; margin: 0; width: 100%; line-height: 1.3; }
        
        /* 3. LOGIKA PAGE BREAK (Pindah Halaman) */
        .page-break { page-break-after: always; display: block; clear: both; }
        
        /* 4. HEADER DOKUMEN */
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { font-size: 16px; font-weight: 800; margin: 0; text-transform: uppercase; letter-spacing: 0.5px; }
        .header p { margin: 2px 0; font-size: 12px; }
        
        /* 5. INFO KELAS (KOTAK) */
        .class-info { text-align: center; margin-bottom: 20px; font-size: 14px; font-weight: 800; border: 2px solid #000; padding: 8px; background-color: #f1f5f9; text-transform: uppercase; }

        /* 6. TABEL DATA */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 6px 5px; text-align: left; border: 1px solid #000; vertical-align: middle; }
        th { background-color: #e2e8f0; text-align: center; font-weight: 700; text-transform: uppercase; font-size: 10px; }
        
        /* Utility Classes */
        .center { text-align: center; }
        .bold { font-weight: 600; }
        
        /* 7. FOOTER TTD & NOTES */
        .notes { margin-top: 20px; border: 1px dashed #64748b; padding: 10px 15px; background-color: #f8fafc; page-break-inside: avoid; }
        .footer-signature { margin-top: 30px; float: right; width: 250px; text-align: center; page-break-inside: avoid; }

        /* 8. PRINT SAFE */
        @media print { thead { display: table-header-group; } tr { page-break-inside: avoid; break-inside: avoid; } }
    </style>
</head>
<body onload="window.print()">

    @foreach($groupedJadwal as $kelasId => $items)
        @php
            // Grouping Level 2: Pisahkan UTS dan UAS beda halaman
            $examGroups = $items->groupBy('jenis_ujian');
            $totalGroups = $examGroups->count();
            $iteration = 0;
        @endphp

        @foreach($examGroups as $jenisUjian => $subItems)
            @php
                $firstItem = $subItems->first();
                $kelasData = $firstItem->kelas;
                $iteration++;
                // Cek halaman terakhir
                $isLastPage = ($loop->parent->last && $iteration == $totalGroups);
                
                // LOGIKA JUDUL FORMAL
                $judulUjian = ($jenisUjian == 'UTS') ? 'PENILAIAN TENGAH SEMESTER' : 
                             (($jenisUjian == 'UAS') ? 'PENILAIAN AKHIR SEMESTER' : 'UJIAN SEKOLAH');
            @endphp

            <div class="{{ !$isLastPage ? 'page-break' : '' }}">
                
                <div class="header">
                    <h1>JADWAL {{ $judulUjian }}</h1>
                    <p>SMK AVICENA - TAHUN PELAJARAN {{ now()->year }}/{{ now()->addYear()->year }}</p>
                </div>

                <div class="class-info">
                    KELAS: {{ $kelasData->nama_kelas ?? 'Nama Kelas Tidak Ditemukan' }}
                </div>

                <table>
                    <thead>
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 18%">Hari/Tanggal</th>
                            <th style="width: 14%">Waktu</th>
                            <th style="width: 28%">Mata Pelajaran</th>
                            <th style="width: 25%">Pengawas</th>
                            <th style="width: 10%">Ruang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subItems as $index => $jadwal)
                        <tr>
                            <td class="center">{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($jadwal->tanggal_ujian)->locale('id')->isoFormat('dddd, DD MMMM Y') }}</td>
                            <td class="center">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</td>
                            
                            <td class="bold">{{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}</td>
                            
                            <td>
                                {{ $jadwal->guru->nama_guru ?? $jadwal->guru->nama_lengkap ?? 'Belum ditentukan' }}
                            </td>

                            <td class="center bold">
                                {{ $jadwal->ruangan->kode_ruangan ?? $jadwal->ruangan->nama_ruangan ?? '-' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="notes">
                    <strong>TATA TERTIB PESERTA:</strong>
                    <ul style="margin-top: 5px; padding-left: 20px; margin-bottom: 0; font-size: 10px;">
                        <li>Hadir 15 menit sebelum ujian dimulai.</li>
                        <li>Wajib membawa kartu peserta ujian.</li>
                        <li>Dilarang membawa HP/Alat komunikasi.</li>
                        <li>Berpakaian seragam lengkap dan rapi.</li>
                    </ul>
                </div>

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