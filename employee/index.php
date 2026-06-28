<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include("../config.php");

if(!isset($_SESSION["user"])){

    header("Location: ../pages/login.php");

    exit();
}

if(isset($_POST["send_request"])){

    $username = $_SESSION["user"];
    $leave_type = $_POST["leave_type"];
    $start_date = $_POST["start_date"];
    $end_date = $_POST["end_date"];
    $sql = "INSERT INTO leave_requests
    (username,leave_type,start_date,end_date)
    VALUES
    ('$username','$leave_type','$start_date','$end_date')";

    mysqli_query($conn,$sql);
    $success = "İzin talebi gönderildi!";
}

?>

<!DOCTYPE html>
<html lang="tr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Çalışan Paneli</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

    <nav>

        <div class="logo">
         <img src="../assets/images/logo.jpg" alt="Logo">
         PermiFlow
        </div>

        <ul>

            <li>
                <a href="../pages/logout.php">
                    Çıkış Yap
                </a>
            </li>

        </ul>

    </nav>


    <div class="dashboard-container">

        <h1>
            Hoş Geldiniz,
            <?php echo $_SESSION["user"]; ?>
        </h1>

        <p>
            Buradan yeni izin talebi oluşturabilirsiniz.
        </p>

        <div class="add-employee">
            <h2>İzin Talebi Oluştur</h2>
            <?php

            if(isset($success)){
                echo "<p style='color:green;'>$success</p>";
                }
     ?>

        <form method="POST">

            <select name="leave_type" required>

                <option value="">
                    İzin Türü Seç
                </option>

                <option>Yıllık İzin</option>

                <option>Hastalık İzni</option>

                <option>Mazeret İzni</option>

            </select>

            <label>Başlangıç Tarihi</label>

            <input 
            type="date" 
            name="start_date"
            required>

            <label>Dönüş Tarihi</label>

            <input
            type="date" 
            name="end_date"
            required>

            <button 
            type="submit"
            name="send_request">

                Talep Gönder

            </button>

        </form>
        
    </div> </div>

    <footer>

        <p>
            © 2026 Personel ve İzin Yönetim Sistemi | Tüm Hakları Saklıdır.
        </p>
   
    </footer>

</body>

</html>