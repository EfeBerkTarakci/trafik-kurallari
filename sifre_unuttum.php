<?php
session_start();
require_once 'db_config.php';

$message = "";
$show_password_form = false; // Yeni şifre formunu gösterip göstermeyeceğimizi belirler
$target_user_id = 0;         // Şifresini sıfırlayacağımız kullanıcının ID'si

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Eğer formdan email ve yeni_sifre geliyorsa, şifreyi güncelleme aşamasındayız
    if (isset($_POST['email']) && isset($_POST['new_password'])) {
        
        $email = $_POST['email'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Kullanıcıyı tekrar kontrol et ve ID'sini al
        $stmt = $conn->prepare("SELECT id FROM kullanicilar WHERE eposta = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $target_user_id = $user['id'];

            if ($new_password !== $confirm_password) {
                $message = "<p class='error'>❌ Şifreler eşleşmiyor.</p>";
                $show_password_form = true; // Formu tekrar göster
            } elseif (strlen($new_password) < 6) {
                $message = "<p class='error'>❌ Şifre en az 6 karakter olmalıdır.</p>";
                $show_password_form = true; // Formu tekrar göster
            } else {
                // Şifreyi hashle ve güncelle
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                $stmt_update = $conn->prepare("UPDATE kullanicilar SET sifre = ? WHERE id = ?");
                $stmt_update->bind_param("si", $hashed_password, $target_user_id);

                if ($stmt_update->execute()) {
                    $message = "<p class='success'>✅ Şifreniz başarıyla sıfırlandı! Şimdi giriş yapabilirsiniz.</p>";
                    // Başarılı olursa formu gizle
                } else {
                    $message = "<p class='error'>❌ Şifre sıfırlanırken bir hata oluştu: " . $stmt_update->error . "</p>";
                }
                $stmt_update->close();
            }
        } else {
            $message = "<p class='error'>❌ E-posta adresi bulunamadı.</p>";
        }

    } 
    // Eğer formdan sadece email geliyorsa, yeni şifre formunu gösterme aşamasındayız
    elseif (isset($_POST['email']) && !isset($_POST['new_password'])) {
        
        $email = $_POST['email'];

        $stmt = $conn->prepare("SELECT id FROM kullanicilar WHERE eposta = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            // Kullanıcı bulundu. Şifre değiştirme formunu göster
            $user = $result->fetch_assoc();
            $target_user_id = $user['id']; 
            $show_password_form = true;
            $message = "<p class='success'>E-posta onaylandı. Lütfen yeni şifrenizi belirleyin.</p>";
        } else {
            $message = "<p class='error'>❌ Belirtilen e-posta adresi sistemimizde kayıtlı değildir.</p>";
        }
        $stmt->close();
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

        <?php if (!$show_password_form): ?>
            <p>Lütfen kayıtlı e-posta adresinizi girin.</p>
            <form method="POST" action="sifre_unuttum.php" style="margin-top: 20px;">
                <input type="email" name="email" placeholder="Kayıtlı E-posta Adresiniz" required>
                <button type="submit" class="btn">Devam Et</button>
            </form>
        <?php elseif ($show_password_form): ?>
            <p>Yeni şifrenizi belirleyin.</p>
            <form method="POST" action="sifre_unuttum.php" style="margin-top: 20px;">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email']); ?>">
                
                <input type="password" name="new_password" placeholder="Yeni Şifre" required>
                <input type="password" name="confirm_password" placeholder="Yeni Şifre Tekrar" required>
                <button type="submit" class="btn">Şifreyi Güncelle</button>
            </form>
        <?php endif; ?>
        
        <p style="margin-top: 20px;"><a href="giris.php">Giriş Sayfasına Geri Dön</a></p>
    </section>
</body>
</html>