@include('components.navbar')
<h3>Edit Penerbit</h3>
<form action="{{ route('penerbit.update',$penerbit->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="">Nama Penerbit</label>
        <input type="text" name="nama_penerbit" id="" value="{{ $penerbit->nama_penerbit }}">
    </div>
    <div class="form-group">
        <label for="">Deskripsi</label>
        <input type="text" name="deskripsi" id="" value="{{ $penerbit->deskripsi }}">
    </div>
    <button type="submit" class="tombol">Edit</button>
</form>
@include('components.footer')