<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Tugas</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4fcf6; /* Background abu-abu kehijauan yang sangat lembut */
        }
        /* Custom Tema Hijau Kampus */
        .bg-green-campus {
            background-color: #2ec4b6 !important; /* Hijau toska muda segar */
            background: linear-gradient(135deg, #20a090 0%, #48cfae 100%) !important; /* Gradasi hijau fresh */
        }
        .text-green-campus {
            color: #1b7a6e !important;
        }
        .btn-green-campus {
            background-color: #2ec4b6;
            color: white;
            border: none;
        }
        .btn-green-campus:hover {
            background-color: #1b7a6e;
            color: white;
        }
        /* Kustomisasi Badge & Elemen Primer agar Selaras dengan Hijau */
        .bg-primary {
            background-color: #20a090 !important;
        }
        .text-primary {
            color: #20a090 !important;
        }
        .btn-primary {
            background-color: #20a090 !important;
            border-color: #20a090 !important;
        }
        .btn-primary:hover {
            background-color: #188073 !important;
            border-color: #188073 !important;
        }
        .btn-outline-primary {
            color: #20a090 !important;
            border-color: #20a090 !important;
        }
        .btn-outline-primary:hover {
            background-color: #20a090 !important;
            color: white !important;
        }
        .card-header.bg-primary {
            background: linear-gradient(135deg, #20a090 0%, #39cca3 100%) !important;
        }
    </style>
</head>
<body>

<!-- NAVBAR UTAMA -->
<nav class="navbar navbar-expand-lg navbar-dark bg-green-campus shadow mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="http://localhost/manajemen_tugas/dashboard">
            <i class="bi bi-mortarboard-fill fs-3"></i>
            <span>UNIVERSITAS RAMOD RANGGA</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <?php if (isset($_SESSION['user'])): ?>
                    <!-- Bagian ini hanya tampil jika user SUDAH login -->
                    <li class="nav-item">
                        <span class="nav-link text-white active me-2">
                            <i class="bi bi-person-circle me-1"></i>
                            <?= htmlspecialchars($_SESSION['user']['username']); ?> 
                            <span class="badge bg-light text-green-campus fw-bold ms-1" style="font-size: 0.75rem;">
                                <?= strtoupper($_SESSION['user']['role']); ?>
                            </span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm text-green-campus fw-bold rounded-pill px-3 shadow-sm me-1" href="http://localhost/manajemen_tugas/dashboard/profile">
                            <i class="bi bi-gear-fill me-1"></i>Profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm" href="http://localhost/manajemen_tugas/auth/logout" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </a>
                    </li>
                <?php else: ?>
                    <!-- Bagian ini tampil jika user BELUM login (di halaman login) -->
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm text-green-campus fw-bold rounded-pill px-3 shadow-sm" href="http://localhost/manajemen_tugas/auth/login">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <!-- Tempat menampilkan Flash Message -->
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type']; ?> alert-dismissible fade show shadow-sm" role="alert">
            <?php 
                if($_SESSION['flash']['type'] === 'success') echo '<i class="bi bi-check-circle-fill me-2"></i>';
                else echo '<i class="bi bi-exclamation-triangle-fill me-2"></i>';
            ?>
            <?= $_SESSION['flash']['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>