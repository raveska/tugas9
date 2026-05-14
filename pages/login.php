<?php
if(isset($_POST['login'])){

    include 'koneksi.php';

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE username='$username'
         AND password='$password'"
    );

    $data = mysqli_fetch_assoc($query);

    if($data){
        $_SESSION['user'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        echo "<script>window.location='index.php?page=home';</script>";
        exit();
    }else{
        echo "
        <div class='alert alert-danger text-center'>
            <i class='fa fa-exclamation-circle'></i> Username atau password salah!
        </div>
        ";
    }
}
?>

<div class="row justify-content-center mt-5">

    <div class="col-md-5">

        <div class="card shadow">

            <div class="card-header bg-primary text-white text-center">
                <h3><i class="fa fa-lock"></i> Login</h3>
            </div>

            <div class="card-body">

                <form method="POST">

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text"
                               name="username"
                               class="form-control"
                               placeholder="Masukkan username">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Masukkan password">
                    </div>

                    <button type="submit"
                            name="login"
                            class="btn btn-primary w-100">
                        <i class="fa fa-sign-in-alt"></i> Login
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>