@include('components.navbar')
<h3>penerbit</h3>
    <table>
        <tbody>
            <tr>
                <td width="150px">Nama Penerbit</td>
                <td width="2px">:</td>
                <td>{{ $penerbit->nama_penerbit }}</td>
            </tr>
            <tr>
                <td width="150px">deskripsi</td>
                <td width="2px">:</td>
                <td>{{ $penerbit->deskripsi }}</td>
            </tr>
        </tbody>
    </table>
@include('components.footer')