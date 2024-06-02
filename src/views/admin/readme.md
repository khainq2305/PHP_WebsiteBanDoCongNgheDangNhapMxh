Base Layouts:
change to ./public/....... if not possible to use __DIR__

<?php
include __DIR__ . '/layouts/header.php';
?>

<div class="container-scroller">
    <?php
    include __DIR__ . '/layouts/navbar.php';
    ?>
    <div class="container-fluid page-body-wrapper">
        <?php
            include __DIR__ . '/layouts/sidebar.php';
        ?>
        <div class="main-panel">
            <div class="content-wrapper">
                <?php
                    include __DIR__ . '/pages/Dashboard/Dashboard.php';
                ?>
            </div>

            <?php
                include __DIR__ . '/layouts/footer.php';
            ?>
        </div>
    </div>
</div>
<?php
include __DIR__ . '/layouts/script.php';
?>
</body>

</html>