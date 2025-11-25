@include('components.navbar')
<h3>penerbit</h3>
<a href="{{ route('penerbit.create') }}" class="tombol">Tambah Data</a>
        <table>
            <thead>
                <tr>
                    <th>no</th>
                    <th>Nama Penerbit</th>
                    <th>aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($allpenerbit as $key => $r)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $r->nama_penerbit }}</td>
                        <td>
                            <form action="{{ route('penerbit.destroy',$r->id) }}" method="POST">
                                <a href="{{ route('penerbit.show',$r->id) }}" class="tombol">Detail</a>
                                <a href="{{ route('penerbit.edit',$r->id) }}" class="tombol">Edit</a>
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