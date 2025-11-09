<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Data Siswa</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #000000, #4d0000, #660000);
            color: white;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
            background: rgba(0, 0, 0, 0.75);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.6);
        }

        .title-box {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
        }

        h1 {
            text-align: center;
            color: #fff;
            font-size: 24px;
            background: rgba(255, 0, 0, 0.3);
            padding: 10px 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.7);
            text-shadow: 0 0 8px #ff4d4d;
            border: 1px solid rgba(255, 100, 100, 0.6);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-add {
            background-color: #ff0000;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-add:hover {
            background-color: #cc0000;
            transform: scale(1.05);
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-box input {
            width: 250px;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ff6666;
            background: rgba(255, 80, 80, 0.2);
            color: #fff;
            box-shadow: 0 0 8px rgba(255, 100, 100, 0.5);
            transition: 0.3s;
        }

        .search-box input:focus {
            background: rgba(255, 100, 100, 0.4);
            box-shadow: 0 0 10px #ff6666;
            outline: none;
        }

        .search-box button {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            background-color: #ff4d4d;
            color: white;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 0 8px rgba(255, 0, 0, 0.6);
            transition: 0.3s;
        }

        .search-box button:hover {
            background-color: #ff1a1a;
            box-shadow: 0 0 12px #ff3333;
        }

        table {
            width: 100%;
            max-width: 1000px; /* sedikit lebih lebar */
            margin: 0 auto 25px auto;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 0, 0, 0.3);
        }

        th, td {
            border: 1px solid #ff0000;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #330000;
            color: #ffcccc;
        }

        tr:hover {
            background-color: rgba(255, 0, 0, 0.1);
        }

        .btn {
            padding: 7px 15px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-edit {
            background-color: #ffa500;
            color: white;
        }

        .btn-delete {
            background-color: #ff3333;
            color: white;
        }

        .btn-edit:hover {
            background-color: #e69500;
        }

        .btn-delete:hover {
            background-color: #cc0000;
        }

        .pesan {
            text-align: center;
            margin-top: 20px;
            background: rgba(255, 0, 0, 0.15);
            padding: 12px;
            border-radius: 8px;
            color: #ffcccc;
            font-style: italic;
        }

        .pesan form {
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        input[name="isi_pesan"] {
            width: 50%;
            max-width: 300px;
            padding: 8px;
            border-radius: 6px;
            border: none;
            background: rgba(40, 0, 0, 0.7);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">

        <!-- Kotak judul -->
        <div class="title-box">
            <h1>Manajemen Data Siswa</h1>
        </div>

        <!-- Top bar -->
        <div class="top-bar">
            <a href="{{ route('siswa.create') }}" class="btn-add">+ Tambah Siswa</a>

            <div class="search-box">
                <form method="GET" action="{{ route('siswa.index') }}">
                    <input type="text" name="search" placeholder="🔍 Cari siswa..." value="{{ request('search') }}">
                    <button type="submit">Cari</button>
                </form>
            </div>
        </div>

        <!-- Tabel data siswa -->
        <table>
            <tr>
                <th>ID</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Tanggal Lahir</th>
                <th>Aksi</th>
            </tr>
            @foreach($siswas as $siswa)
            <tr>
                <td>{{ $siswa->id }}</td>
                <td>{{ $siswa->nis }}</td>
                <td>{{ $siswa->nama }}</td>
                <td>{{ $siswa->kelas }}</td>
                <td>{{ $siswa->jurusan }}</td>
                <td>{{ $siswa->tanggal_lahir }}</td>
                <td>
                    <!-- Tombol Edit & Hapus sejajar -->
                    <div style="display: flex; justify-content: center; gap: 5px;">
                        <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-edit">Edit</a>

                        <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </table>

        <!-- Form pesan -->
        <div class="pesan">
            <form method="POST" action="{{ route('siswa.pesan') }}">
                @csrf
                <input type="text" name="isi_pesan" placeholder="Ketik pesan..." value="{{ old('isi_pesan') }}">
                <button type="submit" class="btn-add">Kirim</button>
            </form>

            @if($pesan)
                <p>Pesan terakhir: <strong>{{ $pesan }}</strong></p>
            @endif
        </div>

    </div>
</body>
</html>
