@extends('layouts.app')

@section('title', 'Cetak Jadwal Ujian')
@section('page-title', 'Cetak Jadwal Ujian')

@section('content')
<div class="print-container">
    <div class="print-header">
        <h1>SMK AVICENA</h1>
        <p>JADWAL UJIAN {{ now()->format('Y') }}</p>
        <p>Diunduh pada: {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
    </div>

    @if($jadwals->isEmpty())
        <p class="text-center text-gray-500 mt-8">Tidak ada jadwal ujian.</p>
    @else
        <table class="print-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Guru</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Ruangan</th>
                    <th>Jenis</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jadwals as $index => $jadwal)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $jadwal->mataPelajaran->nama_mapel }}</td>
                    <td>{{ $jadwal->kelas->nama_kelas }}</td>
                    <td>{{ $jadwal->guru->nama_lengkap ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($jadwal->tanggal_ujian)->format('d M Y') }}</td>
                    <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                    <td>{{ $jadwal->ruangan->nama_ruangan }}</td>
                    <td>
                        @if($jadwal->jenis_ujian == 'UTS') UTS
                        @elseif($jadwal->jenis_ujian == 'UAS') UAS
                        @else {{ $jadwal->jenis_ujian }}
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="print-footer">
            <p>Mengetahui,</p>
            <p class="mt-16">Kepala Sekolah</p>
        </div>
    @endif
</div>

<script>
    // Cetak otomatis saat halaman dimuat (opsional)
    window.addEventListener('load', () => {
        // Bisa diaktifkan jika ingin langsung cetak
        // window.print();
    });
</script>
@endsection