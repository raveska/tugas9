<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_uas"
);

if(!$conn){
    die("Koneksi gagal");
}

?>