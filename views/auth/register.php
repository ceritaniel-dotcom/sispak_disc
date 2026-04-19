<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register - Sistem Pakar DISC</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
html, body {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
}

/* SMART AI GRADIENT */
body {
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

@keyframes gradientBG {
    0% { background-position: 0% 50% }
    50% { background-position: 100% 50% }
    100% { background-position: 0% 50% }
}

/* Decorative Blur Circle */
body::before {
    content: "";
    position: absolute;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(255,255,255,0.15), transparent 70%);
    top: -200px;
    right: -200px;
    border-radius: 50%;
}

/* Glass Card */
.register-card {
    width: 430px;
    border-radius: 25px;
    backdrop-filter: blur(18px);
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.25);
    color: white;
    box-shadow: 0 25px 60px rgba(0,0,0,0.4);
    position: relative;
    z-index: 2;
}

/* Input */
.form-control {
    border-radius: 12px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
}

.form-control::placeholder {
    color: rgba(255,255,255,0.7);
}

.form-control:focus {
    box-shadow: 0 0 12px rgba(255,255,255,0.6);
    border-color: white;
    background: rgba(255,255,255,0.15);
    color: white;
}

/* Input group text */
.input-group-text {
    border-radius: 12px 0 0 12px;
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
}

/* Button Primary */
.btn-primary {
    border-radius: 12px;
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    border: none;
    font-weight: 600;
    letter-spacing: 0.5px;
    transition: 0.3s;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,114,255,0.5);
}

/* Button Secondary */
.btn-light {
    border-radius: 12px;
    font-weight: 500;
}

/* Brand Title */
.brand-title {
    font-weight: bold;
    color: white;
    text-align: center;
    margin-bottom: 25px;
    font-size: 24px;
    letter-spacing: 1px;
}

/* Logo */
.corner-logo {
    position: absolute;
    top: 40px;
    left: 60px;
    width: 220px;
    opacity: 0.9;
    filter: drop-shadow(0 0 15px rgba(0,0,0,0.6));
}
</style>
</head>

<body>

<img src="/sispak_disc/public/assets/images/logo.png" class="corner-logo">

<div>
<div class="brand-title">
<i class="bi bi-cpu"></i> DISC Expert System
</div>

<div class="card p-4 register-card">

<h4 class="text-center fw-bold mb-4">
<i class="bi bi-person-plus"></i> Daftar Akun Peserta
</h4>

<form method="POST" action="index.php?url=auth/doRegister">

<!-- NAMA -->
<div class="mb-3">
    <div class="input-group">
        <span class="input-group-text">
            <i class="bi bi-person"></i>
        </span>
        <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
    </div>
</div>

<!-- EMAIL -->
<div class="mb-3">
    <div class="input-group">
        <span class="input-group-text">
            <i class="bi bi-envelope"></i>
        </span>
        <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>
</div>

<!-- PASSWORD -->
<div class="mb-3">
    <div class="input-group">
        <span class="input-group-text">
            <i class="bi bi-lock"></i>
        </span>
        <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
        <span class="input-group-text" style="cursor:pointer;" onclick="togglePassword()">
            <i class="bi bi-eye" id="eyeIcon"></i>
        </span>
    </div>
</div>

<!-- NIK -->
<div class="mb-3">
    <div class="input-group">
        <span class="input-group-text">
            <i class="bi bi-card-text"></i>
        </span>
        <input type="text"
               name="nik"
               class="form-control"
               placeholder="Nomor Induk Kependudukan (16 digit)"
               maxlength="16"
               pattern="[0-9]{16}"
               title="NIK harus 16 digit angka"
               required>
    </div>
</div>

<button class="btn btn-primary w-100 mb-3">
Daftar
</button>

<a href="index.php?url=auth/login" class="btn btn-light w-100">
Kembali ke Login
</a>

</form>

<div class="text-center mt-4 small" style="opacity:0.7;">
DISC Expert System © | Developed by Daniel Hermanto <?= date('Y') ?>
</div>

</div>
</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");

    if (password.type === "password") {
        password.type = "text";
        eyeIcon.classList.remove("bi-eye");
        eyeIcon.classList.add("bi-eye-slash");
    } else {
        password.type = "password";
        eyeIcon.classList.remove("bi-eye-slash");
        eyeIcon.classList.add("bi-eye");
    }
}
</script>

</body>
</html>