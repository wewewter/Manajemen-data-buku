@include('components.navbar')
<h3>Buat Buku</h3>
<form action="{{ route('buku.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="">Judul Buku</label>
        <input type="text" name="judul" id="" placeholder="Masukkan Nama Buku">
    </div>
    <div class="form-group">
        <label for="">Author</label>
        <input type="text" name="author" id="" placeholder="Masukkan Nama Author">
    </div>
    <div class="form-group">
        <label for="">Tahun terbit</label>
        <input type="text" name="tahun_terbit" id="" placeholder="Masukkan Tahun Terbit">
    </div>
    <div class="form-group">
        <label for="penerbit">penerbit</label>
        <select name="penerbit_id" id="">
            @foreach ($penerbit as $p)
                <option value="{{ $p->id }}">{{ $p->nama_penerbit }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="kategori">kategori</label>
        <select name="kategori_id" id="">
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    
    <button type="submit" class="tombol">Tambah</button>
</form>
@include('components.footer')