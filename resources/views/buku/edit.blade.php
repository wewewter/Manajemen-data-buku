@include('components.navbar')
<h3>Edit Buku</h3>
<form action="{{ route('buku.update',$buku->id) }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="">Judul Buku</label>
        <input type="text" name="judul" id="" placeholder="{{ $buku->judul }}">
    </div>
    <div class="form-group">
        <label for="">Author</label>
        <input type="text" name="author" id="" placeholder="{{ $buku->author }}">
    </div>
    <div class="form-group">
        <label for="">Tahun terbit</label>
        <input type="text" name="tahun_terbit" id="" placeholder="{{ $buku->tahun_terbit }}">
    </div>
    <div class="form-group">
        <label for="penerbit">penerbit</label>
        <select name="penerbit_id" id="">
            @foreach ($penerbit as $p)
                <option value="{{ $p->id }}" {{ ($p->id == $buku->penerbit_id) ? 'selected':''}}>{{ $p->nama_penerbit }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="kategori">kategori</label>
        <select name="kategori_id" id="">
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" {{ ($k->id == $buku->kategori_id) ? 'selected':''}}>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    
    <button type="submit" class="tombol">Tambah</button>
</form>
@include('components.footer')