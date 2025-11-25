@include('components.navbar')
<h3>buku</h3>
<a href="{{ route('buku.create') }}" class="tombol">Tambah Data</a>
        <table>
            <thead>
                <tr>
                    <th>no</th>
                    <th>Judul</th>
                    <th>Developer</th>
                    <th>Tahun Terbit</th>
                    <th>penerbit</th>
                    <th>kategori</th>
                    <th>aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($allbuku as $key => $r)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $r->judul }}</td>
                        <td>{{ $r->author }}</td>
                        <td>{{ $r->tahun_terbit }}</td>
                        <td>{{ $r->penerbit->nama_penerbit }}</td>
                        <td>{{ $r->kategori->nama_kategori }}</td>
                        <td>
                            <form action="{{ route('buku.destroy',$r->id) }}" method="POST">
                                <a href="{{ route('buku.show',$r->id) }}" class="tombol">Detail</a>
                                <a href="{{ route('buku.edit',$r->id) }}" class="tombol">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="tombol">hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
@include('components.footer')