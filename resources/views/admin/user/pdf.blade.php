<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th colspan="5" align="center">Data User</th>
        </tr>
        <tr>
            <th colspan="5" align="center">
                Di Cetak : Tanggal : {{ $tanggal }} Jam : {{ $jam }}
            </th>
        </tr>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($user as $item)
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->email }}</td>
                <td align="center">{{ $item->role }}</td>
                <td align="center">
                    @if ($item->is_tugas == false)
                        Belum Ditugaskan
                    @else
                        Sudah Ditugaskan
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
