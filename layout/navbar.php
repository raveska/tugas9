<div class="list-group mt-3">

    <a href="?page=home"
    class="list-group-item list-group-item-action">
        Home
    </a>

    <a href="?page=about"
    class="list-group-item list-group-item-action">
        About Me
    </a>

    <a href="?page=contact"
    class="list-group-item list-group-item-action">
        Contact Me
    </a>

    <a href="?page=level"
    class="list-group-item list-group-item-action">
        Level Pendidikan
    </a>

    <a href="?page=studies"
    class="list-group-item list-group-item-action">
        Riwayat Studi
    </a>
    <ul class="navbar-nav">

    <?php if(isset($_SESSION['user'])){ ?>

        <!-- Tampil kalau sudah login -->
        <li class="nav-item">
            <a class="nav-link text-white" href="logout.php">
                Logout
            </a>
        </li>

        <li class="nav-item">
            <span class="nav-link text-white">
                <i class="fa fa-user"></i> <?= $_SESSION['user']; ?>
            </span>
        </li>

    <?php }else{ ?>

        <!-- Tampil kalau belum login -->
        <li class="nav-item">
            <a class="nav-link" href="index.php?page=login">
                Login
            </a>
        </li>

    <?php } ?>

</ul>
</div>
