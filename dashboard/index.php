<?php

session_start();
include("../config.php");
if(!isset($_SESSION["user"])){
    header("Location: ../pages/login.php");
    exit();
}

if(isset($_GET["approve"])){
    $id = $_GET["approve"];
    $sql = "UPDATE leave_requests SET status='Onaylandı' WHERE id=$id";
    mysqli_query($conn,$sql);
    header("Location: index.php");
    exit();
}

if(isset($_GET["reject"])){
    $id = $_GET["reject"];
    $sql = "UPDATE leave_requests SET status='Reddedildi' WHERE id=$id";
    mysqli_query($conn,$sql);
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script>
    function updateDateTime(){
        const now = new Date();
        document.getElementById("dateTime").innerHTML = now.toLocaleString("tr-TR");
    }
    window.onload = function() {
        setInterval(updateDateTime, 1000);
        updateDateTime();
    }
    </script>
</head>

<body>

    <!-- Navbar -->

    <nav>
       <div class="logo">
         <img src="../assets/images/logo.jpg" alt="Logo">
         PermiFlow
       </div>

        <ul>
            <li><a href="#">Dashboard</a></li>
            <li><a href="../pages/logout.php">Çıkış Yap</a></li>
        </ul>
    </nav>

    <!-- Dashboard İçerik -->
    <div class="dashboard-container">
        <h1>
            Hoş Geldiniz,
            <?php echo $_SESSION["user"]; ?>
        </h1>

        <p>Personel yönetim sistemine hoş geldiniz.</p>
        <div class="date-time" id="dateTime"></div>

        <!-- Kartlar -->
         <div class="cards">
            <div class="card">
                <h2>
                <?php
                $sql = "SELECT * FROM users WHERE role='employee'";
                $result = mysqli_query($conn,$sql);
                echo mysqli_num_rows($result);
                ?>
                </h2>
                <p>Toplam Personel</p>
            </div>

            <div class="card">
                <h2>
                <?php
                $sql = "SELECT * FROM leave_requests WHERE status='Bekliyor'";
                $result = mysqli_query($conn,$sql);
                echo mysqli_num_rows($result);
                ?>
                </h2>
                <p>Bekleyen İzin</p>
            </div>

            <div class="card">
                <h2>4</h2>
                <p>Departman</p>
            </div>

         </div>
                <!-- Personel Listesi -->
        <div class="table-container">
          <div class="employee-section">
            <h2>İzin Talepleri</h2>

            <table>
                <tr>
                    <th>Kullanıcı</th>
                    <th>Departman</th>
                    <th>İzin Türü</th>
                    <th>Başlangıç</th>
                    <th>Dönüş</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>

                <?php
                $sql = "SELECT * FROM leave_requests";
                $result =mysqli_query($conn,$sql);
                while($row = mysqli_fetch_assoc($result)){
                ?>

                <tr>
                    <td>
                        <?php echo $row["username"]; ?>
                    </td>
                    <td>
                        <?php
                        $username = $row["username"];
                        $user_sql = "SELECT * FROM users WHERE username='$username'";
                        $user_result = mysqli_query($conn,$user_sql);
                        $user = mysqli_fetch_assoc($user_result);
                        echo $user["department"];
                        ?>
                    </td>

                    <td>
                        <?php echo $row["leave_type"]; ?>
                    </td>

                    <td>
                        <?php echo $row["start_date"]; ?>
                    </td>

                    <td>
                        <?php echo $row["end_date"]; ?>
                    </td>

                    <td class="<?php
                    if ($row['status'] == 'Onaylandı'){echo 'approved';}
                    else if ($row['status'] == 'Reddedildi'){echo 'rejected';}
                    else {echo 'pending';}
                    ?>">
                    
                    <?php echo $row["status"]; ?>
                    </td>

                    <td>
                        <a href="?approve=<?php echo $row['id']; ?>">
                            <button class="approve-btn">
                            Onayla
                            </button>
                        </a>

                        <a href="?reject=<?php echo $row['id']; ?>">
                            <button class="reject-btn">
                                Reddet
                            </button>
                        </a>
                    </td>
                </tr>
                <?php
                }
                ?>
            </table>
          </div>
       </div>

                <!-- Son Aktiviteler -->
        <div class="activity-section">
            <h2>Son Aktiviteler</h2>

            <?php
            $sql = "SELECT * FROM leave_requests ORDER BY id DESC LIMIT 5";
            $result = mysqli_query($conn,$sql);
            while($row = mysqli_fetch_assoc($result)){
            ?>

            <li>
            <?php echo $row["username"]; ?>
            kişisi
            <?php echo $row["leave_type"]; ?>
            talebi oluşturdu.
            </li>
            <?php }
            ?>
        </div>
        
    </div>
    <footer>
        <p>
            © 2026 Personel ve İzin Yönetim Sistemi | Tüm Hakları Saklıdır
        </p>
    </footer>
</body>

</html>