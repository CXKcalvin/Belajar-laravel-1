<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | Buku Tamu - Dark Edition</title>
    <link rel="stylesheet" href="/css/login.css">
</head>
<body>
    <div class="shadow-overlay"></div>
    <div class="candle-flicker"></div>
    
    <div class="card">
        <h1>⚰ MASUK ⚰</h1>
        <div class="subtitle">Kembali ke dalam kegelapan...</div>
        @if(@session('gagal'))
            <div style="color: white">
                {{ session('gagal') }}
            </div>
        @endif
        
        <form action="/login/submit" method="POST">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="alamat@kegelapan.com" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="********" required>
            </div>

            <button type="submit">MASUK</button>
        </form>

        <div class="register-link">
            Belum terdaftar? <a href="/register">Daftar di sini</a>
        </div>
    </div>

    <script>
        // Efek mata mengawasi
        for(let i = 0; i < 8; i++) {
            let eye = document.createElement('div');
            eye.classList.add('eye');
            eye.style.left = Math.random() * 100 + '%';
            eye.style.top = Math.random() * 100 + '%';
            eye.style.animationDelay = Math.random() * 6 + 's';
            document.body.appendChild(eye);
        }
    </script>
</body>
</html>