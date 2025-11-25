@include('components.navbar')
<h3>kategori</h3>
<a href="{{ route('kategori.create') }}" class="tombol">Tambah Data</a>
        <table>
            <thead>
                <tr>
                    <th>no</th>
                    <th>Nama Kategori</th>
                    <th>aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($allkategori as $key => $r)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $r->nama_kategori }}</td>
                        <td>
                            <form action="{{ route('kategori.destroy',$r->id) }}" method="POST">
                                <a href="{{ route('kategori.edit',$r->id) }}" class="tombol">Edit</a>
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