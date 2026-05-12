<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register | Buku Tamu - Dark Edition</title>
    <link rel="stylesheet" href="/css/register.css">
</head>
<body>
    <div class="card">
        <h1>⚠ DAFTAR</h1>
        @if(@session('gagal'))
            <div style="color: white">
                {{ session('gagal') }}
            </div>
        @endif

        <div class="subtitle">Masukkan data Anda ke dalam kegelapan...</div>
        
        <form action="/register/submit" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" placeholder="Siapa namamu?" required autocomplete="off">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="alamat@gelap.com" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="********" required>
            </div>

            <button type="submit">MASUK KE KEGELAPAN</button>
        </form>

        <div class="login-link">
            Sudah terdaftar? <a href="/login">Masuk ke sini</a>
        </div>
    </div>

    <script>
        // Efek partikel darah
        for(let i = 0; i < 30; i++) {
            let particle = document.createElement('div');
            particle.classList.add('blood-particle');
            particle.style.left = Math.random() * 100 + '%';
            particle.style.bottom = Math.random() * 100 + '%';
            particle.style.width = Math.random() * 8 + 2 + 'px';
            particle.style.height = particle.style.width;
            particle.style.animationDelay = Math.random() * 8 + 's';
            particle.style.animationDuration = Math.random() * 5 + 5 + 's';
            document.body.appendChild(particle);
        }
    </script>
</body>
</html>