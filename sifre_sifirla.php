<?php
session_start();
require_once 'db_config.php';

$token = $_GET['token'] ?? '';
$message = "";
$valid_token = false;

if (empty($token)) {
    $message = "<p class='error'>❌ Geçersiz sıfırlama bağlantısı.</p>";
} else {
    // 1. Token'ı kontrol et (geçerli mi ve süresi doldu mu?)
    $stmt = $conn->prepare("SELECT id FROM kullanicilar WHERE reset_token = ? AND reset_token_expires > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // Token geçerli
        $user = $result->fetch_assoc();
        $user_id = $user['id'];
        $valid_token = true;
    } else {
        $message = "<p class='error'>❌ Sıfırlama bağlantısı geçersiz veya süresi dolmuş.</p>";
    }

    // 2. Yeni şifre formunun POST ile gönderilip gönderilmediğini kontrol et
    if ($_SERVER["REQUEST_METHOD"] == "POST" && $valid_token) {
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($new_password !== $confirm_password) {
            $message = "<p class='error'>❌ Şifreler eşleşmiyor.</p>";
        } elseif (strlen($new_password) < 6) {
            $message = "<p class='error'>❌ Şifre en az 6 karakter olmalıdır.</p>";
        } else {
            // Yeni şifreyi hashle
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Yeni şifreyi kaydet ve token'ı temizle
            $stmt_update = $conn->prepare("UPDATE kullanicilar SET sifre = ?, reset_token = NULL, reset_token_expires = NULL WHERE id = ?");
            $stmt_update->bind_param("si", $hashed_password, $user_id);

            if ($stmt_update->execute()) {
                $message = "<p class='success'>✅ Şifreniz başarıyla sıfırlandı. Şimdi giriş yapabilirsiniz.</p>";
                $valid_token = false; // Formu gizle
            } else {
                $message = "<p class='error'>❌ Şifre sıfırlanırken bir hata oluştu.</p>";
            }
            $stmt_update->close();
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Şifre Sıfırlama</title>
    <link rel="stylesheet" href="style.css">
	
	<link rel="icon" type="image/png" href="resim/Başlıksız-2.png">
    
  <link rel="stylesheet" href="style.css">
    <style>
        .page-center {
            min-height: 80vh; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 60px 20px; text-align: center;
        }
        .page-center input { width: 300px; padding: 12px; margin-bottom: 15px; border: 1px solid #bbb; border-radius: 5px; }
        .page-center .btn { width: 300px; }
    </style>
</head>
<body>
    <header>
        </header>
    <section class="page-center">
        <h1>Şifre Sıfırlama</h1>
        
        <div id="message" style="margin-top: 15px;">
            <?php echo $message; ?> 
        </div>

        <?php if ($valid_token): ?>
        <p>Lütfen yeni şifrenizi girin.</p>
        <form method="POST" action="sifre_sifirla.php?token=<?php echo htmlspecialchars($token); ?>" style="margin-top: 20px;">
            <input type="password" name="new_password" placeholder="Yeni Şifre" required>
            <input type="password" name="confirm_password" placeholder="Yeni Şifre Tekrar" required>
            <button type="submit" class="btn">Şifreyi Güncelle</button>
        </form>
        <?php endif; ?>
        
        <p style="margin-top: 20px;"><a href="giris.php">Giriş Sayfasına Geri Dön</a></p>
    </section>
</body>
</html>