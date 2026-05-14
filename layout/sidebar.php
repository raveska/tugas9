<div class="mt-3">

    <p class="text-muted fw-bold px-3">MENU</p>

    <a href="?page=home"
    class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2 px-3">
        <i class="fa fa-house"></i> Home
    </a>

    <a href="?page=about"
    class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2 px-3">
        <i class="fa fa-address-card"></i> About Me
    </a>

    <a href="?page=contact"
    class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2 px-3">
        <i class="fa fa-paper-plane"></i> Contact Me
    </a>

    <a href="?page=level"
    class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2 px-3">
        <i class="fa fa-school"></i> Level Pendidikan
    </a>

    <a href="?page=studies"
    class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2 px-3">
        <i class="fa fa-book-open"></i> Riwayat Studi
    </a>

    <?php if(isset($_SESSION['user'])){ ?>

        <a href="logout.php"
        class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2 px-3 text-danger">
            <i class="fa fa-right-from-bracket"></i> Logout
        </a>

    <?php }else{ ?>

        <a href="?page=login"
        class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2 px-3 text-primary">
            <i class="fa fa-right-to-bracket"></i> Login
        </a>

    <?php } ?>

</div>