<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>LOGIN - DISC EXPERT SYSTEM</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
html, body {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
}

/* SMART TECH GRADIENT */
body {
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

@keyframes gradientBG {
    0% { background-position: 0% 50% }
    50% { background-position: 100% 50% }
    100% { background-position: 0% 50% }
}

/* Decorative Glow */
body::before {
    content: "";
    position: absolute;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(0,255,255,0.15), transparent 70%);
    top: -200px;
    right: -200px;
    border-radius: 50%;
}

/* Logo */
.corner-logo {
    position: absolute;
    top: 40px;
    left: 50px;
    width: 260px;
    opacity: 0.9;
    filter: drop-shadow(0 0 15px rgba(0,0,0,0.6));
}

/* Wrapper */
.main-wrapper {
    flex: 1;
    display: flex;
    align-items: center;
}

/* Glass Description Box */
.glass-box {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(18px);
    border-radius: 25px;
    padding: 40px;
    border: 1px solid rgba(255,255,255,0.15);
    box-shadow: 0 20px 60px rgba(0,0,0,0.4);
}

/* Login Card */
.login-card {
    width: 420px;
    border-radius: 25px;
    backdrop-filter: blur(18px);
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.25);
    color: white;
    box-shadow: 0 25px 60px rgba(0,0,0,0.5);
}

/* Input */
.form-control {
    border-radius: 12px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
}

.form-control:focus {
    box-shadow: 0 0 12px rgba(0,255,255,0.6);
    border-color: #00f2ff;
    background: rgba(255,255,255,0.15);
    color: white;
}

.input-group-text {
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
    border-radius: 12px 0 0 12px;
}

/* Button */
.btn-primary {
    border-radius: 12px;
    background: linear-gradient(135deg, #00f2ff, #0072ff);
    border: none;
    font-weight: 600;
    letter-spacing: 0.5px;
    transition: 0.3s;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,242,255,0.5);
}

/* Footer */
.footer-custom {
    text-align: center;
    color: white;
    padding: 15px 0;
    font-size: 14px;
    opacity: 0.7;
}
</style>
</head>

<body>

<img src="/sispak_disc/public/assets/images/logo.png" class="corner-logo">

<div class="container-fluid main-wrapper">
<div class="row w-100">

<!-- LEFT SIDE -->
<div class="col-md-6 d-flex align-items-center ps-5">
    <div class="glass-box text-white">

        <h2 class="fw-bold mb-4 display-5 text-uppercase">
            DISC <span style="color:#00f2ff;">Expert Intelligence</span>
        </h2>

        <p class="fs-5 opacity-75" style="line-height:1.8; font-weight:300;">
            Advanced <strong>Expert System</strong> berbasis 
            <span style="color:#00f2ff;">Forward Chaining Algorithm</span> 
            untuk analisis kepribadian DISC secara objektif dan strategis 
            dalam mendukung mutasi serta penempatan karyawan 
            di <strong>PT Digitama Sinergi Indonesia</strong>.
        </p>

    </div>
</div>

<!-- RIGHT SIDE -->
<div class="col-md-6 d-flex justify-content-center align-items-center">
    <div class="card p-4 login-card">

        <h4 class="text-center mb-4 fw-bold">
            <i class="bi bi-person-circle"></i> Login
        </h4>

        <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $_SESSION['error']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form method="POST" action="index.php?url=auth/doLogin">

            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" name="password" id="password" class="form-control" required>
                    <span class="input-group-text" style="cursor:pointer;" onclick="togglePassword()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </span>
                </div>
            </div>

            <button class="btn btn-primary w-100 fw-bold">
                Login
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="index.php?url=auth/register" class="text-white text-decoration-none">Daftar</a> |
            <a href="index.php?url=auth/forgotPassword" class="text-white text-decoration-none">Lupa Password</a>
        </div>

        <div class="text-center mt-4 small" style="opacity:0.7;">
            DISC Expert System © | Developed by Daniel Hermanto <?= date('Y') ?>
        </div>

    </div>
</div>

</div>
</div>

<div class="footer-custom">
    © <?= date('Y') ?> PT Digitama Sinergi Indonesia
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