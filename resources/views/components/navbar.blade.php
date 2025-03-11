<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('halaman-utama') }}">Komunitas Insaba</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ url('learning-path') }}">Learning Path</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Program</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Capaian & Dampak</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Lainnya</a></li>
            </ul>
            <button type="button" class="btn btn-outline-dark ms-3" data-bs-toggle="modal" data-bs-target="#loginModal">
              Masuk
            </button>
            <a href="{{ route('daftar-email') }}" class="btn btn-dark ms-2">Daftar</a>
        </div>
    </div>
</nav>


<section class="text-center py-5">
</section>

<!-- Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content p-3">
            <div class="modal-header">
                <h5 class="modal-title" id="loginModalLabel">Masuk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="mb-3 input-group">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">👁️</button>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ url('lupa-pass') }}" class="text-decoration-none">Lupa Password?</a>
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



