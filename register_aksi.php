<?php
    include "koneksi.php";
 
    if(isset($_POST['register'])){
        $nama = $_POST['nama'];
        $username = $_POST['username'];
        $password = password_hash($_POST['password']);

        mysqli_query($koneksi, "INSERT INTO user('nama','username','password'), VALUES('$nama','$username','$password')");

        echo "Account succesfully created!";
    }

    ?>