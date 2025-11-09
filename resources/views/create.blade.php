<!-- resources/views/create.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background: linear-gradient(135deg, #000000, #4d0000, #660000); 
            color: white; 
            margin: 0; 
            padding: 0; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
        }

        .container { 
            width: 400px; 
            background: rgba(0, 0, 0, 0.75); 
            border-radius: 12px; 
            padding: 25px; 
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.6); 
        }

        h1 { 
            text-align: center; 
            color: #fff; 
            font-size: 22px; 
            margin-bottom: 20px; 
            background: rgba(255, 0, 0, 0.3); 
            padding: 10px; 
            border-radius: 10px; 
            box-shadow: 0 0 10px rgba(255, 0, 0, 0.7); 
            text-shadow: 0 0 6px #ff4d4d; 
            border: 1px solid rgba(255, 100, 100, 0.6); 
        }

        form { 
            display: flex; 
            flex-direction: column; 
            gap: 12px; 
        }

        input { 
            padding: 8px; 
            border-radius: 6px; 
            border: none; 
            background: rgba(40, 0, 0, 0.7); 
            color: white; 
        }

        button { 
            background: #ff0000; 
            color: white; 
            font-weight: bold; 
            padding: 10px; 
            border-radius: 6px; 
            border: none; 
            cursor: pointer; 
            transition: 0.3s; 
        }

        button:hover { 
            background: #cc0000; 
        }

        span { 
            color: #ff9999; 
            font-size: 12px; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tambah Siswa</h1>

        <form action="{{ route('siswa.store') }}" method="POST">
            @csrf
            <input type="text" name="nis" placeholder="NIS" value="{{ old('nis') }}">
            @error('nis') <span>{{ $message }}</span> @enderror

            <input type="text" name="nama" placeholder="Nama" value="{{ old('nama') }}">
            @error('nama') <span>{{ $message }}</span> @enderror

            <input type="text" name="kelas" placeholder="Kelas" value="{{ old('kelas') }}">
            @error('kelas') <span>{{ $message }}</span> @enderror

            <input type="text" name="jurusan" placeholder="Jurusan" value="{{ old('jurusan') }}">
            @error('jurusan') <span>{{ $message }}</span> @enderror

            <input type="date" name="tanggal_lahir" placeholder="Tanggal Lahir" value="{{ old('tanggal_lahir') }}">
            @error('tanggal_lahir') <span>{{ $message }}</span> @enderror

            <button type="submit">Tambah Siswa</button>
        </form>
    </div>
</body>
</html>
