<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include("../config.php");

if(isset($_POST["login"])){

    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users 
            WHERE username='$username' 
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_assoc($result);
        $_SESSION["user"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        if($user["role"] == "admin"){

            header("Location: ../dashboard/index.php");

        }else{

            header("Location: ../employee/index.php");
        }

    }else{

        $error = "Kullanıcı adı veya şifre yanlış!";
    }
}

?>

<!DOCTYPE html>
<html lang="tr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

    <nav>
        <div class="logo">
            <img src="../assets/images/logo.jpg" alt="Logo">
            PermiFlow
        </div>
        <ul>
            <li><a href="../index.php">Ana Sayfa</a></li>
        </ul>
    </nav>

    <div class="login-container">

        <h1>Giriş Yap</h1>

        <?php
        
        if(isset($error)){

            echo "<p style='color:red;'>$error</p>";
        }

        ?>

        <form method="POST">

            <input 
            type="text" 
            name="username"
            placeholder="Kullanıcı Adı"
            required>

            <input 
            type="password" 
            name="password"
            placeholder="Şifre"
            required>

            <button type="submit" name="login">
                Giriş Yap
            </button>

        </form>

    </div>

    <footer>

        <p>
            © 2026 Personel ve İzin Yönetim Sistemi | Tüm Hakları Saklıdır.
        </p>
   
    </footer>

</body>

</html>