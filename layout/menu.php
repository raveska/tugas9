<?php
$page = $_GET['page'] ?? 'home';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">

        <a class="navbar-brand" href="index.php">MyPage</a>

        <button class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link <?= $page=='home'?'active':'' ?>" href="?page=home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $page=='about'?'active':'' ?>" href="?page=about">About Me</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $page=='contact'?'active':'' ?>" href="?page=contact">Contact Me</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown">
                        My Studies
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="?page=level">Level Pendidikan</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="?page=studies">Riwayat Studi</a>
                        </li>
                    </ul>
                </li>

            </ul>

            <ul class="navbar-nav ms-auto">

                <?php if(isset($_SESSION['user'])){ ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown">
                            <i class="fa fa-user"></i> <?= $_SESSION['user']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item text-danger" href="logout.php">
                                    <i class="fa fa-sign-out-alt"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>

                <?php }else{ ?>

                    <li class="nav-item">
                        <a class="nav-link" href="?page=login">
                            <i class="fa fa-sign-in-alt"></i> Login
                        </a>
                    </li>

                <?php } ?>

            </ul>

        </div>
    </div>
</nav>