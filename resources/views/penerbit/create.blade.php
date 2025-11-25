@include('components.navbar')
<h3>Buat Penerbit</h3>
<form action="{{ route('penerbit.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="">Nama Penerbit</label>
        <input type="text" name="nama_penerbit" id="" placeholder="Masukkan Nama Penerbit">
    </div>
    <div class="form-group">
        <label for="">Deksripsi</label>
        <input type="text" name="deskripsi" id="" placeholder="Deskripsi">
    </div>
    <button type="submit" class="tombol">Tambah</button>
</form>
@include('components.footer')