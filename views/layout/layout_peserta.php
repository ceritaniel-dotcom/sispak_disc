<?php
if (!empty($data)) extract($data);
require __DIR__ . '/header.php';
?>

<style>
.peserta-wrapper {
    display: flex;
    min-height: 100vh;
}

.peserta-sidebar {
    width: 250px;
    background: linear-gradient(135deg, #000000, #434343);
    padding-top: 20px;
}

.peserta-sidebar a {
    color: #ffffff;
    display: block;
    padding: 12px 18px;
    text-decoration: none;
    transition: 0.3s;
}

.peserta-sidebar a:hover {
    background: #334155;
    padding-left: 24px;
}

.peserta-content {
    flex: 1;
    padding: 10px;
    background: #f1f5f9;
}

</style>

<div class="peserta-wrapper">

    <div class="peserta-sidebar">
        <?php require __DIR__ . '/sidebar_peserta.php'; ?>
    </div>

    <div class="peserta-content">
        <?php require __DIR__ . '/../' . $view . '.php'; ?>
    </div>

</div>

<?php require __DIR__ . '/footer.php'; ?>