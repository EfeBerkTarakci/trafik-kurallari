<?php
session_start();
require_once 'db_config.php'; // Veritabanı bağlantısı dahil edildi

// Kullanıcı zaten giriş yapmışsa direkt profile yönlendir
if (isset($_SESSION['user_id'])) {
    header("Location: kullanici.php");
    exit;
}

$message = ""; // Kullanıcıya gösterilecek mesaj

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Şifreyi şifrele (Hash) - GÜVENLİK ÖNEMLİ!
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Veritabanına kaydetme (Prepared Statements kullanarak güvenli kayıt)
    $sql = "INSERT INTO kullanicilar (ad_soyad, eposta, sifre) VALUES (?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $hashed_password);

    if ($stmt->execute()) {
        $message = "<p class='success'>✅ Kayıt başarılı! Şimdi giriş sayfasına yönlendiriliyorsunuz...</p>";
        
        // Başarılı kayıttan sonra kullanıcıyı Giriş sayfasına yönlendir
        header("Refresh: 3; URL=giris.php"); 
        
    } else {
        // Hata durumunda (Örn: e-posta benzersiz değilse)
        if ($conn->errno == 1062) {
             $message = "<p class='error'>❌ Bu e-posta adresi zaten kayıtlıdır.</p>";
        } else {
             $message = "<p class='error'>❌ Kayıt hatası: " . $stmt->error . "</p>";
        }
    }

    $stmt->close();
}
// NOT: Bağlantıyı HTML render edildikten sonra kapatmak daha temizdir.
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Kaydı</title>
    <link rel="stylesheet" href="style.css">
	
	<link rel="icon" type="image/png" href="resim/Başlıksız-2.png">
    
    <link rel="stylesheet" href="style.css">
    <style>
        .register-page {
            min-height: 80vh; /* Sayfanın uzunluğunu artırır */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
            text-align: center;
            background-color: #fff;
        }

        .register-page form {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .register-page input {
            width: 300px;
            padding: 12px;
            border: 1px solid #bbb;
            border-radius: 5px;
            font-size: 1em;
        }

        .register-page .btn {
            background-color: #d32f2f;
            color: #fff;
            border: none;
            cursor: pointer;
            padding: 12px 25px;
        }
        
        .register-page .btn:hover {
            background-color: #b71c1c;
        }

        #registerMessage {
            margin-top: 15px;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .error {
            color: red;
            font-weight: bold;
        }
		  html, body {
    height: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
}
.page-content, .info {
    flex: 1 0 auto;
}
footer {
    flex-shrink: 0;
    background-color: #d32f2f !important; /* Trafik cezaları sayfasındaki kırmızı renk */
    color: white !important;
    text-align: center;
    padding: 20px 0;
    width: 100%;
    margin-top: auto; /* İçerik azsa en alta iter */
    box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
}

footer p {
    margin: 0;
    font-size: 14px;
    font-weight: bold;
}
    </style>
</head>
<body>
    <section class="register-page">
        <h1>Kullanıcı Kaydı 📝</h1>

        <form id="registerForm" method="POST" action="kayit.php">
            <input type="text" id="name" name="name" placeholder="Ad Soyad" required>
            <input type="email" id="email" name="email" placeholder="E-posta Adresi" required>
            <input type="password" id="password" name="password" placeholder="Şifre" required>
            <button type="submit" class="btn">Kayıt Ol</button>
        </form>

        <div id="registerMessage" style="margin-top: 15px;">
            <?php echo $message; ?> 
        </div>
        <p style="margin-top: 20px;"><a href="giris.php">Zaten Hesabım Var (Giriş Yap)</a></p>
    </section>
    
    <footer>
        <p>© 2025 Trafik Kuralları Web Sitesi | Tüm Hakları Saklıdır</p>
    </footer>
</body>
</html>