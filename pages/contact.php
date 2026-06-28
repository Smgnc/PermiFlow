<!DOCTYPE html>
<html lang="tr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>İletişim</title>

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

            <li><a href="about.php">Hakkımızda</a></li>

            <li><a href="contact.php">İletişim</a></li>

        </ul>

    </nav>

    <main class="dashboard-container">

        <h1>Bize Ulaşın</h1>
        <p>Soru, görüş ve önerileriniz için aşağıdaki formu doldurabilir veya iletişim bilgilerimizden bize ulaşabilirsiniz.</p>

        <div class="contact-wrapper">
            
            <div class="contact-form">
                <h3>Mesaj Gönderin</h3>
                <form action="#" method="POST">
                    
                    <label>Adınız Soyadınız</label>
                    <input type="text" name="name" placeholder="Adınız Soyadınız" required>

                    <label>E-posta Adresiniz</label>
                    <input type="email" name="email" placeholder="ornek@mail.com" required>

                    <label>Mesajınız</label>
                    <textarea name="message" rows="5" placeholder="Mesajınızı buraya yazın..." required></textarea>

                    <button type="submit">Gönder</button>
                    
                </form>
            </div>

            <div class="contact-info">
                <h3>İletişim Bilgileri</h3>
                <p><strong>Adres:</strong> PermiFlow tamamen dijital bir platformdur, fiziksel ofisimiz bulunmamaktadır.</p>
                <p><strong>E-posta:</strong> <a href="mailto:info@permiflow.com">info@permiflow.com</a></p>
                <p><strong>Telefon:</strong> <a href="tel:05555555555">0555 555 55 55</a></p>
            </div>

        </div>

    </main>

    <footer>

        <p>
            © 2026 Personel ve İzin Yönetim Sistemi | Tüm Hakları Saklıdır.
        </p>

    </footer>

</body>

</html>