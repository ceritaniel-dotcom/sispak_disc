<?php
if (!empty($data)) {
    extract($data);
}
?>

<?php require __DIR__ . '/header.php'; ?>
<?php require __DIR__ . '/sidebar_direksi.php'; ?>

<div class="content-wrapper">
    <?php require __DIR__ . '/../' . $view . '.php'; ?>
</div>

<?php require __DIR__ . '/footer.php'; ?>