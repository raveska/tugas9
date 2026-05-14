<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Personal Home Page</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://bootswatch.com/5/cerulean/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'layout/header.php'; ?>
<?php include 'layout/menu.php'; ?>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-3">
            <?php include 'layout/sidebar.php'; ?>
        </div>

        <div class="col-md-9">
            <?php include 'layout/main.php'; ?>
        </div>

    </div>
</div>

<?php include 'layout/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/script.js"></script>
<script src="js/script.js"></script>

</body>
</html>