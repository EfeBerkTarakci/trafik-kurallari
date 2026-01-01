<?php
session_start();
require_once 'db_config.php';

$login_message = "";

// Süre dolduğu için yönlendirme yapıldıysa mesajı ayarla
if (isset($_GET['mesaj']) && $_GET['mesaj'] == 'oturum_kapandi') {
    $login_message = "<p class='error' style='color:#e67e22;'>⚠️ Güvenliğiniz için 10 Saniyelik hareketsizlik sonrası oturumunuz kapatıldı.</p>";
}

if (isset($_SESSION['user_id'])) {
    header("Location: kullanici.php");
    exit;
}

// ... (Geri kalan POST ve veritabanı işlemleri aynı kalacak) ...
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login_email'])) {
    $email = $_POST['login_email'] ?? '';
    $password = $_POST['login_password'] ?? '';
    
    $sql = "SELECT id, ad_soyad, eposta, sifre FROM kullanicilar WHERE eposta = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['sifre'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['ad_soyad'];
            $_SESSION['user_email'] = $user['eposta'];
            $_SESSION['son_aktivite'] = time(); // Giriş anında süreyi başlat
            header("Location: kullanici.php");
            exit;
        } else {
            $login_message = "<p class='error'>❌ E-posta veya şifre hatalı.</p>";
        }
    } else {
        $login_message = "<p class='error'>❌ E-posta veya şifre hatalı.</p>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Girişi</title>
    <link rel="stylesheet" href="style.css">
	
	<link rel="icon" type="image/png" href="resim/Başlıksız-2.png">
    
    <link rel="stylesheet" href="style.css">
    <style>
        /* Giriş formunu ortalamak için CSS */
        .login-page {
            min-height: 80vh; 
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
            text-align: center;
            background-color: #fff;
        }
        .login-page form {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
        .login-page input {
            width: 300px;
            padding: 12px;
            border: 1px solid #bbb;
            border-radius: 5px;
            font-size: 1em;
        }
        .login-page .btn {
            /* style.css'deki buton stili kullanılacak */
            width: 300px; 
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <a href="index.php">
                <img src="resim/Başlıksız-1.png" alt="Trafik Kuralları Logo" style="height: 80px; vertical-align: middle;">
            </a>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Ana Sayfa</a></li>
                <li><a href="kullanici.php">Kullanıcı</a></li>
                </ul>
        </nav>
    </header>

    <section class="login-page">
        <h1>Kullanıcı Girişi 🔑</h1>
        
        <form id="loginForm" method="POST" action="giris.php"> 
            <input type="email" id="login_email" name="login_email" placeholder="E-posta Adresi" required>
            <input type="password" id="login_password" name="login_password" placeholder="Şifre" required>
            <button type="submit" class="btn">Giriş Yap</button>
        </form>
        
        <div id="loginMessage" style="margin-top: 15px;">
            <?php echo $login_message; ?> 
        </div>
        
        <p style="margin-top: 20px;">
            Hesabınız yok mu? <a href="kayit.php">Hemen Kayıt Ol!</a>
        </p>

        <p style="margin-top: 10px; font-size: 0.9em;">
            <a href="sifre_unuttum.php">Şifremi Unuttum</a>
        </p>
    </section>

    <footer>
        <p>© 2025 Trafik Kuralları Web Sitesi | Tüm Hakları Saklıdır</p>
    </footer>

</body>
</html>