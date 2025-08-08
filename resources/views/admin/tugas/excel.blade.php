<table width="100%" border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th colspan="5" align="center" style="font-size: 16px; font-weight: bold;">
                Data Tugas Siswa
            </th>
        </tr>
        <tr>
            <th colspan="3" align="left">
                Tanggal: {{ \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y') }}
            </th>
            <th colspan="2" align="right">
                Pukul: {{ \Carbon\Carbon::now('Asia/Jakarta')->format('H:i') }}
            </th>
        </tr>
        <tr>
            <th width="20" align="center" style="background-color: #d9d9d9;">No</th>
            <th width="20" align="left" style="background-color: #d9d9d9;">Nama</th>
            <th width="350" align="left" style="background-color: #d9d9d9;">Tugas</th>
            <th width="20" align="center" style="background-color: #d9d9d9;">Tanggal Mulai</th>
            <th width="20" align="center" style="background-color: #d9d9d9;">Tanggal Selesai</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tugas as $index => $item)
        <tr>
            <td width="20" align="center">{{ $index + 1 }}</td>
            <td width="20" align="left">{{ $item->user->nama }}</td>
            <td width="20" align="left">{{ $item->tugas }}</td>
            <td width="20" align="center">{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}</td>
            <td width="20" align="center">{{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
