<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dicoding Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>

<x-navbar />


<!-- Hero Section -->
<section class="text-center py-5">
    <div class="container">
        <h1 class="fw-bold">Bangun Karirmu Sebagai Developer Profesional</h1>
        <p>Mulai belajar terarah dengan learning path</p>
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#loginModal"> Belajar Sekarang</button>
    </div>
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

<div class="container my-5">
    <h2 class="text-center">Testimoni Siswa</h2>
    <div id="carouselTestimoni" class="carousel slide" data-bs-ride="carousel">
        
        <!-- Wrapper untuk Testimoni -->
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="p-4 bg-light rounded shadow-sm text-center">
                            <p class="fst-italic">
                                “Dulu, saya sempat tidak percaya diri dengan kemampuan saya. Namun, skills yang saya peroleh dari Dicoding membuat saya berani untuk melamar ke salah satu bank swasta ternama di Indonesia. Akhirnya, saya berhasil diterima sebagai IT Security Specialist di Bank BCA.”
                            </p>
                            <p class="fw-bold">Karlina Surya Witanto</p>
                            <p>IT Security Specialist - <strong>Bank BCA</strong></p>
                            <p>Lulusan Machine Learning & Front-End Web Path</p>
                            <hr>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="p-4 bg-light rounded shadow-sm text-center">
                            <p class="fst-italic">
                                “Belajar di Dicoding membantu saya mendapatkan pekerjaan impian saya sebagai Software Engineer di perusahaan teknologi global.”
                            </p>
                            <p class="fw-bold">Andi Pratama</p>
                            <p>Software Engineer - <strong>Tokopedia</strong></p>
                            <p>Lulusan Back-End Developer Path</p>
                            <hr>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigasi Carousel -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselTestimoni" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselTestimoni" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span>
        </button>
    </div>

    <div class="container-fluid bg-dark text-white text-center py-5 mt-5">
    <h2 class="fw-bold">Tunggu apa lagi?</h2>
    <p>Belajar lebih terarah dengan learning path dan code review</p>
    <a href="{{ route('daftar-email') }}" class="btn btn-light px-4 py-2 fw-bold">BUAT AKUN</a>
</div>

</div>

<x-footer />


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
