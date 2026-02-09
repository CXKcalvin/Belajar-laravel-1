<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formulir</title>
    <link rel="stylesheet" href="/css/formulir.css">
</head>
<body>
    <h1>Welcome Halaman Formulir</h1>
    <div class="container-form">
        <form action="{{route('formulir_tambah')}}" method="post">
            @csrf
            <span>Nama Lengkap</span><br>
            <input type="text" name="nama_lengkap" id="" class="nm_lengkap">
            <br>
            <span>Jenis Instansi</span><br>
            <input type="text" name="jenis_instansi" id="" class="jns_instansi">
            <br>
            <span>Nama Instansi</span><br>
            <input type="text" name="nama_instansi" id="" class="nm_instansi">
            <br>
            <span>Email</span><br>
            <input type="email" name="email" id="">
            <br>
            <span>No Telepon</span><br>
            <input type="number" name="no_telepon" id="" class="no_tlp">
            <br>
            <span>Keperluan</span><br>
            <textarea name="keperluan" id="" cols="64" rows="" class="Keperluan" ></textarea>
            <br>
            <button type="submit" class="submit">Submit</button>
            <button type="button" onclick="window.location.href = '{{route('home')}}'" class="cancel">Cancel</button>
        </form>
    </div>
</body>
</html>