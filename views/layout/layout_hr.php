<?php
if (!empty($data)) extract($data);
require __DIR__ . '/header.php';
?>

<style>
body {
    margin: 0;
}

.hr-wrapper {
    display: flex;
    min-height: 100vh;
}

.hr-sidebar {
    width: 250px;
    background: #1e293b;
    padding-top: 20px;
}

.hr-menu a {
    color: #ffffff;
    display: block;
    padding: 12px 18px;
    text-decoration: none;
    transition: 0.3s;
}

.hr-menu a:hover {
    background: #334155;
    padding-left: 24px;
}

.hr-content {
    flex: 1;
    padding: 30px;
    background: #f1f5f9;
}
</style>

<div class="hr-wrapper">

    <div class="hr-sidebar">
        <?php require __DIR__ . '/sidebar_hr.php'; ?>
    </div>

    <div class="hr-content">
        <?php require __DIR__ . '/../' . $view . '.php'; ?>
    </div>

</div>

<?php require __DIR__ . '/footer.php'; ?>