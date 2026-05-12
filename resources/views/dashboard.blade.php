<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Dashboard | Red Omen</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/css/dashboard.css">
</head>
<body>
<div class="container">
    <div class="dashboard-header">
        <h1><i class="fas fa-skull"></i> DASHBOARD</h1>
        <p>// akses terbatas | buku tamu rahasia</p>
    </div>

    <div class="card">
        <h4><i class="fas fa-user-plus"></i> [+} TAMBAH TAMU</h4>
        <form action="/admin/buku-tamu/tambah" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required>
            </div>
            <div class="form-group">
                <label>Jenis Instansi</label>
                <select name="jenis_instansi">
                    <option value="Umum">Umum</option>
                    <option value="Pelajar">Pelajar</option>
                    <option value="Mahasiswa">Mahasiswa</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nama Instansi</label>
                <input type="text" name="nama_instansi">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>
            <div class="form-group">
                <label>No Telepon</label>
                <input type="number" name="no_telepon">
            </div>
            <div class="form-group">
                <label>Keperluan</label>
                <textarea name="keperluan" rows="3"></textarea>
            </div>
            <button type="submit" class="btn-submit"><i class="fas fa-dagger"></i> KIRIM</button>
        </form>
    </div>

    <div class="card">
        <h4><i class="fas fa-list-ul"></i> DAFTAR TAMU</h4>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                <tr><th>No</th><th>Nama</th><th>Nomer Tlp</th><th>Jenis Instansi</th><th>Instansi</th><th>Keperluan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @foreach($buku_tamu as $no => $data)
                <tr>
                    <td>{{ $no+1 }}</td>
                    <td>{{ $data->nama_lengkap }}</td>
                    <td>{{ $data->no_telepon }}</td>
                    <td>{{ $data->jenis_instansi }}</td>
                    <td>{{ $data->nama_instansi }}</td>
                    <td>{{ Str::limit($data->keperluan, 45) }}</td>
                    <td><div class="action-group">
                        <a href="/admin/buku-tamu/edit/{{ $data->id }}" class="btn-edit">EDIT</a>
                        <button type="button" class="btn-delete" data-id="{{ $data->id }}" data-nama="{{ $data->nama_lengkap }}">HAPUS</button>
                    </div></td>
                </tr>
                @endforeach
                @if(count($buku_tamu) == 0)
                <tr><td colspan="5" style="text-align:center; color:#a55;">⚠ Tidak ada data tamu</td></tr>
                @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal konfirmasi hapus -->
<div id="deleteModal" class="modal-confirm">
    <div class="modal-content">
        <i class="fas fa-exclamation-triangle"></i>
        <h3>Hapus Data?</h3>
        <p id="modalMessage">Anda yakin ingin menghapus tamu ini? Tindakan tidak dapat dibatalkan.</p>
        <div class="modal-buttons">
            <button id="modalConfirmBtn" class="modal-btn confirm">HAPUS</button>
            <button id="modalCancelBtn" class="modal-btn cancel">BATAL</button>
        </div>
    </div>
</div>

<div class="particle" id="bloodRain"></div>
<div class="blood-stain"></div>

<script>
    // Partikel darah
    const container = document.getElementById('bloodRain');
    function createBloodDrop() {
        const drop = document.createElement('div');
        drop.classList.add('drop');
        const size = Math.random() * 8 + 3;
        drop.style.width = size + 'px';
        drop.style.height = size + 'px';
        drop.style.left = Math.random() * 100 + '%';
        drop.style.animationDuration = Math.random() * 4 + 2 + 's';
        drop.style.animationDelay = Math.random() * 5 + 's';
        drop.style.backgroundColor = `rgba(160, 20, 20, ${Math.random() * 0.4 + 0.2})`;
        container.appendChild(drop);
        setTimeout(() => drop.remove(), 7000);
    }
    setInterval(createBloodDrop, 180);
    for(let i=0;i<30;i++) setTimeout(createBloodDrop, i*100);

    // ========= Modal Konfirmasi Custom =========
    const modal = document.getElementById('deleteModal');
    const modalMessage = document.getElementById('modalMessage');
    let currentDeleteUrl = null;

    function showConfirmDelete(url, nama) {
        modalMessage.innerHTML = `Anda yakin ingin menghapus <strong style="color:#ff8888">${nama}</strong>? Data akan hilang selamanya.`;
        currentDeleteUrl = url;
        modal.classList.add('active');
    }

    function hideModal() {
        modal.classList.remove('active');
        currentDeleteUrl = null;
    }

    // Event untuk semua tombol hapus
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama') || 'tamu ini';
            const deleteUrl = `/admin/buku-tamu/delete/${id}`;
            showConfirmDelete(deleteUrl, nama);
        });
    });

    // Konfirmasi hapus
    document.getElementById('modalConfirmBtn').addEventListener('click', function() {
        if (currentDeleteUrl) {
            // Buat form submission
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = currentDeleteUrl;
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);
            document.body.appendChild(form);
            form.submit();
        }
        hideModal();
    });

    // Batal
    document.getElementById('modalCancelBtn').addEventListener('click', hideModal);
    // Klik di luar modal menutup
    modal.addEventListener('click', function(e) {
        if (e.target === modal) hideModal();
    });
</script>
</body>
</html>