<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Siswa</title>
    <style>
        body {
            background: linear-gradient(135deg, #000, #330000, #660000);
            color: white;
            font-family: 'Poppins', sans-serif;
            text-align: center;
            padding: 50px;
        }
        .card {
            background: rgba(0, 0, 0, 0.8);
            border: 2px solid #ff0000;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            margin: auto;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.6);
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ff0000;
            border-radius: 8px;
            background: rgba(30, 0, 0, 0.8);
            color: #fff;
        }
        .btn {
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            background-color: #ff0000;
            color: #fff;
            cursor: pointer;
            transition: 0.3s;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #cc0000;
        }
        h1 {
            text-shadow: 0 0 10px #ff0000;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Edit Data Siswa</h1>

        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="text" name="nis" value="{{ $siswa->nis }}" placeholder="NIS" required><br>
            <input type="text" name="nama" value="{{ $siswa->nama }}" placeholder="Nama" required><br>
            <input type="text" name="kelas" value="{{ $siswa->kelas }}" placeholder="Kelas" required><br>
            <input type="text" name="jurusan" value="{{ $siswa->jurusan }}" placeholder="Jurusan" required><br>
            <input type="date" name="tanggal_lahir" value="{{ $siswa->tanggal_lahir }}" required><br>

            <button type="submit" class="btn">Update</button>
        </form>

        <br>
        <a href="{{ route('siswa.index') }}" style="color: #ff6666; text-decoration: none;">← Kembali</a>
    </div>
</body>
</html>
