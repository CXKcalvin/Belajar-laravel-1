<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Telah Diterima</title>
    <link rel="stylesheet" href="/css/formulir-berhasil.css">
</head>
<body align="center">
 <div class="container">
        <!-- Elemen dekoratif internal -->
        <div class="card-glow"></div>
        <div class="shimmer"></div>
        
        <div class="content">
            <!-- Animasi centang premium -->
            <div class="checkmark-wrapper">
                <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none" />
                    <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8" />
                </svg>
            </div>

            <!-- Pesan utama -->
            <h1>Data Diterima!</h1>
            <p>Terima kasih, data Anda telah tersimpan dengan aman. Kami akan memprosesnya segera.</p>

            <!-- Tombol kembali dengan aksen panah -->
            <a href="{{route('home')}}" class="btn-back">
                <span>←</span> Kembali ke Beranda
            </a>
        </div>
    </div>

    <!-- Efek ekstra: bintang jatuh sederhana (opsional) -->
    <div style="position: fixed; top:0; left:0; width:100%; height:100%; pointer-events: none; z-index: 5; overflow: hidden;">
        <div style="position: absolute; top: 15%; left: 80%; width: 3px; height: 100px; background: linear-gradient(to bottom, rgba(255,255,255,0.6), transparent); transform: rotate(25deg); animation: fallingStar 7s infinite linear; opacity: 0.3;"></div>
        <div style="position: absolute; top: 70%; left: 10%; width: 2px; height: 70px; background: linear-gradient(to bottom, #aaddff, transparent); transform: rotate(15deg); animation: fallingStar 12s infinite linear; opacity: 0.2;"></div>
    </div>
    <style>
        @keyframes fallingStar {
            0% { transform: translateY(-200px) rotate(25deg) scale(1); opacity: 0.4; }
            100% { transform: translateY(100vh) rotate(25deg) scale(0.2); opacity: 0; }
        }
    </style>
    <!-- Catatan: link route home akan diarahkan oleh backend, untuk demo fallback '#' bisa ditambahkan jika perlu -->
    <!-- Agar lebih realistis, kita ganti dengan '#' untuk preview saja, tetapi sesuai template asli menggunakan {{route('home')}} -->
    <!-- Jika ingin preview di sini tanpa backend, bisa ganti sementara href="#", namun kita biarkan sesuai kode awal karena akan digunakan di environment Laravel -->
</body>
</html>