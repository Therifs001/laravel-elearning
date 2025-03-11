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
    <h4 class="mt-2 fw-bold">Daftar Akun Komunitas Insaba</h4>

    <form class="text-start mt-3" method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nama Lengkap -->
        <div class="mb-2">
            <label class="form-label fw-bold">Nama Lengkap</label>
            <input type="text" class="form-control form-control-sm" name="nama" placeholder="Nama Lengkap" value="{{ old('nama') }}" required>
            @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <!-- Email -->
        <div class="mb-2">
            <label class="form-label fw-bold">Email</label>
            <input type="email" class="form-control form-control-sm" name="email" placeholder="Alamat Email" value="{{ old('email') }}" required>
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <!-- Password -->
        <div class="mb-2">
            <label class="form-label fw-bold">Password</label>
            <div class="input-group input-group-sm">
                <input type="password" class="form-control" name="password" placeholder="Masukkan password" id="password" required>
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">👁️</button>
            </div>
            @error('password') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <!-- Tombol Daftar -->
        <div class="mt-3">
            <button type="submit" class="btn btn-dark btn-sm w-100">Daftar</button>
        </div>
    </form>
</div>

<script>
function togglePassword() {
    var passwordField = document.getElementById("password");
    passwordField.type = passwordField.type === "password" ? "text" : "password";
}
</script>


<!-- Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content p-3">
            <div class="modal-header">
                <h5 class="modal-title" id="loginModalLabel">Masuk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Email" value="rifandipamco@gmail.com">
                    </div>
                    <div class="mb-3 input-group">
                        <input type="password" class="form-control" placeholder="Password" id="password">
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                            👁️
                        </button>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="#" class="text-decoration-none">Lupa Password?</a>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-dark w-100">Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        var password = document.getElementById("password");
        if (password.type === "password") {
            password.type = "text";
        } else {
            password.type = "password";
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


        <!-- Garis pemisah -->
        <div class="d-flex align-items-center my-2">
            <hr class="flex-grow-1">
            <span class="mx-2 text-muted small">atau</span>
            <hr class="flex-grow-1">
        </div>

        <!-- Link ke login -->
        <p class="mt-2 text-muted small text-center">Sudah punya akun? <a href="#" class="text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#loginModal">Masuk</a></p>
    </form>
</div>


<section class="text-center py-4">
</section>
<x-footer />

<!-- Script Toggle Password -->
<script>
    function togglePassword() {
        var password = document.getElementById("password");
        password.type = password.type === "password" ? "text" : "password";
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Notifikasi Berhasil -->
@if(session('success'))
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var successToast = new bootstrap.Toast(document.getElementById('successToast'));
        successToast.show();
    });
</script>
@endif


<!-- Notifikasi Email Sudah Terdaftar -->
@if ($errors->has('email'))
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="warningToast" class="toast align-items-center text-dark bg-warning border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                {{ $errors->first('email') }}
            </div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var warningToast = new bootstrap.Toast(document.getElementById('warningToast'));
        warningToast.show();
    });
</script>
@endif

</body>
</html>
