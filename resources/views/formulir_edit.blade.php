<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tamu | Red Omen</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/css/formulir_edit.css">
</head>
<body>
<div class="blood-splatter"></div>
<div class="edit-container">
    <div class="edit-card">
        <div class="edit-header">
            <h4><i class="fas fa-edit"></i> EDIT TAMU</h4>
            <button type="button" onclick="window.location.href='{{ route('dashboard') }}'" class="btn-cancel">
                <i class="fas fa-door-closed"></i> KEMBALI
            </button>
        </div>
        <form action="/admin/buku-tamu/update/{{ $tamu->id }}" method="POST">
            @csrf
            <div class="form-group">
                <label><i class="fas fa-user"></i> Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ $tamu->nama_lengkap }}">
            </div>
            <div class="form-group">
                <label><i class="fas fa-tag"></i> Jenis Instansi</label>
                <select name="jenis_instansi">
                    <option value="Umum" {{ $tamu->jenis_instansi == 'Umum' ? 'selected' : '' }}>Umum</option>
                    <option value="Pelajar" {{ $tamu->jenis_instansi == 'Pelajar' ? 'selected' : '' }}>Pelajar</option>
                    <option value="Mahasiswa" {{ $tamu->jenis_instansi == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                    <option value="Lainnya" {{ $tamu->jenis_instansi == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label><i class="fas fa-building"></i> Nama Instansi</label>
                <input type="text" name="nama_instansi" value="{{ $tamu->nama_instansi }}">
            </div>
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" value="{{ $tamu->email }}">
            </div>
            <div class="form-group">
                <label><i class="fas fa-phone-alt"></i> No Telepon</label>
                <input type="number" name="no_telepon" value="{{ $tamu->no_telepon }}">
            </div>
            <div class="form-group">
                <label><i class="fas fa-comment-dots"></i> Keperluan</label>
                <textarea name="keperluan" rows="3">{{ $tamu->keperluan }}</textarea>
            </div>
            <div class="form-buttons">
                <button type="submit" class="btn-update"><i class="fas fa-skull"></i> UPDATE</button>
                <button type="button" onclick="window.location.href='{{ route('dashboard') }}'" class="btn-cancel">BATAL</button>
            </div>
        </form>
    </div>
</div>

<script>
    function createMote() {
        let mote = document.createElement('div');
        mote.classList.add('red-mote');
        mote.style.left = Math.random() * 100 + '%';
        mote.style.width = mote.style.height = Math.random() * 5 + 2 + 'px';
        mote.style.animationDuration = Math.random() * 5 + 2 + 's';
        mote.style.opacity = Math.random() * 0.8 + 0.1;
        document.body.appendChild(mote);
        setTimeout(() => mote.remove(), 7000);
    }
    setInterval(createMote, 200);
    for(let i=0;i<20;i++) setTimeout(createMote, i*150);
</script>
</body>
</html>