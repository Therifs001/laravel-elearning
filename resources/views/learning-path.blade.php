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

<!-- Konten Utama -->
<div class="container">
    <div class="row">
        <!-- Aktivitas Belajar -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-3">
                <div class="card-header fw-bold">📚 Aktivitas Belajar</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <span class="badge bg-warning text-dark">Sedang dipelajari</span><br>
                        <strong> pemograman website dasar </strong>
                        <a href="#" class="float-end text-primary">Lanjutkan</a>
                    </li>
                    <li class="list-group-item">
                        <span class="badge bg-warning text-dark">Sedang dipelajari</span><br>
                        <strong> pemograman javascript </strong>
                        <a href="#" class="float-end text-primary">Lanjutkan</a>
                    </li>
                    <li class="list-group-item">
                        <span class="badge bg-warning text-dark">Sedang dipelajari</span><br>
                        <strong> Coming soon </strong>
                        <a href="#" class="float-end text-primary">Lanjutkan</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Aktivitas Lain -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">📝 Aktivitas Lain</div>
                <div class="card-body">
                    <p class="text-muted">Belum ada aktivitas.</p>
                    <div class="d-flex gap-2">
                        <div class="p-3 bg-light rounded">
                            <strong>📅 Telusuri event dari Dicoding</strong>
                        </div>
                        <div class="p-3 bg-light rounded">
                            <strong>🚀 Telusuri challenge dari Dicoding</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-footer />
