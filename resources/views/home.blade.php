<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Header / Judul -->
    <div class="max-w-4xl mx-auto pt-16 pb-10 px-6 text-center">
        <div class="flex justify-center mb-6">
            <img src="/images/Laravel.png" alt="Laravel Logo" class="laravel-logo ">
        </div>
        
        <h1 class="text-5xl font-bold mb-3 title-underline">
            Pengertian Laravel
        </h1>
        <p class="text-lg text-gray-600">Kerangka kerja PHP paling populer untuk pengembangan web modern</p>
    </div>

    <!-- Isi Utama -->
    <div class="max-w-4xl mx-auto px-6 pb-16">
        <div class="content-card bg-white rounded-3xl shadow-lg p-10 md:p-14 fade-in">
            
            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                <p>
                    Laravel adalah kerangka kerja pengembangan web berbasis PHP yang mengadopsi pola arsitektur 
                    <strong>Model-View-Controller (MVC)</strong>. Framework ini dirancang untuk membuat proses pengembangan menjadi lebih cepat, 
                    bersih, dan menyenangkan dengan menyediakan banyak fitur siap pakai.
                </p>
                
                <p class="mt-6">
                    Laravel menyediakan infrastruktur lengkap seperti routing, autentikasi, middleware, Eloquent ORM, 
                    sistem migrasi database, hingga tools untuk testing dan deployment. Sintaksnya yang elegan membuat 
                    kode lebih mudah dibaca dan dipelihara.
                </p>
            </div>

            <div class="mt-10 pt-8 border-t border-gray-100">
                <p class="text-gray-700 leading-relaxed">
                    Manfaat utama Laravel adalah <strong>efisiensi tinggi</strong>, keamanan bawaan yang kuat (protection dari SQL Injection, CSRF, dll), 
                    dokumentasi yang sangat baik, serta komunitas yang besar. Cocok untuk membangun aplikasi kecil hingga enterprise level.
                </p>
            </div>

            <!-- Tombol -->
            <div class="text-center mt-12">
                <a href="{{route('formulir')}}">
                    <button class="bg-orange-500 hover:bg-orange-600 text-white px-10 py-4 rounded-2xl text-lg font-medium flex items-center gap-3 mx-auto">
                        <i class="fas fa-book-open"></i>
                        Isi Buku Tamu
                    </button>
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-8 text-gray-500 text-sm border-t">
        &copy; 2026 Belajar Laravel | CXKcalvin
    </footer>

</body>
</html>