<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dicoding Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tambahkan Bootstrap jika belum ada -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<x-navbar />

<div class="container text-center shadow-sm p-3 bg-white rounded">
    <h4 class="mt-2 fw-bold">Lupa password</h4>

    <form class="text-start mt-3">
        @csrf

        

        <!-- Email -->
        <div class="mb-2">
            <label class="form-label fw-bold">Email</label>
            <input type="email" class="form-control form-control-sm" name="email" placeholder="Alamat Email" value="{{ old('email') }}" required>
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <!-- Tombol Daftar -->
        <div class="mt-3">
            <button type="submit" class="btn btn-dark btn-sm w-100">Kirim Permintaan</button>
        </div>
    </form>
</div>



</body>
</html>
