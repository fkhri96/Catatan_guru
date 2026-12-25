<table>
    <tr><td colspan="8"><strong>Rekap Absensi {{ $rekap->kelas->nama_kelas }}</strong></td></tr>
    <tr><td colspan="8">SMK Muhammadiyah 4 Boyolali, {{ $rekap->namaBulan() }}</td></tr>
    <tr><td colspan="8">Hari tercatat: {{ $rekap->hariTercatat }}</td></tr>
    <tr></tr>
    <tr>
        @foreach (['No', 'Nama Murid', 'NIS', 'Hadir', 'Izin', 'Sakit', 'Alpa', 'Kehadiran (%)'] as $kolom)
            <th><strong>{{ $kolom }}</strong></th>
        @endforeach
    </tr>
    @foreach ($rekap->baris as $b)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b->nama }}</td>
            <td>{{ $b->nis }}</td>
            @foreach ($b->jumlah as $n)
                <td>{{ $n }}</td>
            @endforeach
            <td>{{ $b->persen ?? '' }}</td>
        </tr>
    @endforeach
</table>
