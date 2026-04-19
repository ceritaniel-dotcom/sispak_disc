<?php
if (!empty($data)) extract($data);
require __DIR__ . '/header.php';
?>

<style>
.admin-wrapper {
    display: flex;
    min-height: 100vh;
}

.admin-sidebar {
    width: 250px;
    background: linear-gradient(135deg, #000000, #434343);
    padding-top: 20px;
}

.admin-menu a {
    color: #ffffff;
    display: block;
    padding: 12px 18px;
    text-decoration: none;
    transition: 0.3s;
}

.admin-menu a:hover {
    background: #334155;
    padding-left: 24px;
}

.admin-content {
    flex: 1;
    padding: 30px;
    background: #f1f5f9;
}
</style>

<div class="admin-wrapper">

    <div class="admin-sidebar">
        <?php require __DIR__ . '/sidebar_admin.php'; ?>
    </div>

    <div class="admin-content">
        <?php require __DIR__ . '/../' . $view . '.php'; ?>
    </div>

</div>

<?php require __DIR__ . '/footer.php'; ?>