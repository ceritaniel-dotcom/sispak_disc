<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Status Reset Password - Sistem Pakar DISC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #0d6efd, #0dcaf0);
        font-family: 'Segoe UI', sans-serif;
    }

    .card {
        border: none;
        border-radius: 15px;
    }

    .card-header {
        border-radius: 15px 15px 0 0;
        font-size: 18px;
        letter-spacing: 1px;
    }

    .btn {
        border-radius: 10px;
        padding: 10px;
        font-weight: 500;
    }

    .brand-title {
        font-weight: bold;
        color: white;
        text-align: center;
        margin-bottom: 20px;
        font-size: 22px;
        letter-spacing: 1px;
    }

    @keyframes popUp {
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Animasi tombol */
.btn {
    transition: 0.3s ease;
}

.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
</style>
</head>

<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="brand-title">
SISTEM PAKAR ASESMEN DISC
</div>

<div class="card shadow-lg">

<?php if($success): ?>

<div class="card-header bg-primary text-white text-center fw-bold">
Berhasil
</div>

<div class="card-body text-center p-4">

<h5 class="mb-3">Password Berhasil Diubah</h5>
<p class="text-muted">
Silakan login kembali menggunakan password baru Anda.
</p>

<a href="index.php?url=auth/login" class="btn btn-primary w-100 mt-3">
Login Sekarang
</a>

</div>

<?php else: ?>

<div class="card-header bg-danger text-white text-center fw-bold">
Gagal
</div>

<div class="card-body text-center p-4">

<h5 class="mb-3">Reset Password Gagal</h5>
<p class="text-muted">
Email yang Anda masukkan tidak ditemukan dalam sistem.
</p>

<a href="index.php?url=auth/forgotPassword" class="btn btn-primary w-100 mt-3">
Kembali
</a>

</div>

<?php endif; ?>

</div>

</div>
</div>
</div>

</body>
</html>
