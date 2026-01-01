<?php
// Kullanıcı oturumunu kontrol edelim
session_start();
$is_logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trafik Kuralları | Ana Sayfa</title>
    
    <link rel="icon" type="image/png" href="resim/Başlıksız-2.png">
    
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Üst Menü -->
    <header>
        <div class="logo">
            <a href="index.php">
                <img src="resim/Başlıksız-1.png" alt="Trafik Kuralları Logo" style="height: 80px; vertical-align: middle;">
            </a>
        </div>
        <nav>
            <ul>
                <li><a href="index.php" class="active">Ana Sayfa</a></li>
                <li><a href="kullanici.php">Kullanıcı</a></li>
                <li><a href="trafik-kurallari.php">Trafik Kuralları</a></li>
                <li><a href="trafik-isaretleri.php">Trafik İşaretleri</a></li>
                <li><a href="trafik-cezalari.php">Trafik Cezaları</a></li>
                <li><a href="egitim-testi.php" id="testLink">Eğitim Testi</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Bölümü -->
	
	<section class="hero">
        <h1>Güvenli Sürüş, Hayat Kurtarır!</h1>
        <p>Trafik kurallarını öğren, güvenli bir geleceğe adım at.</p>
        
        <div class="hero-actions">
            <?php if ($is_logged_in): ?>
                <a href="kullanici.php" class="btn">👤 Profilim</a>
                <a href="cikis.php" class="btn secondary-btn">Çıkış Yap</a>
            <?php else: ?>
                <a href="kayit.php" class="btn">Yeni Kayıt Ol</a>
                <a href="giris.php" class="btn secondary-btn">Giriş Yap</a>
            <?php endif; ?>
        </div>
    </section> 

    <!-- Bilgilendirme Bölümü -->
    <section class="info">
        <h2>Trafik Bilinci Oluşturmak</h2>
        <p>
            Trafikte dikkatli olmak sadece sürücülerin değil, herkesin sorumluluğudur.
            Trafik kurallarını bilmek, işaretleri tanımak ve cezaları öğrenmek hem güvenliği hem de bilinçli sürüşü sağlar.
        </p>

        <div class="cards">
    
    <a href="trafik-kurallari.php" class="card-link">
        <div class="card">
            <img src="resim/anasayfa1ktu.jpg" alt="Trafik Kuralları Simgesi">
            <h3>Trafik Kuralları</h3>
            <p>Yollarda güvenli sürüş için temel kuralları öğren.</p>
        </div>
    </a>
    
    <a href="trafik-isaretleri.php" class="card-link">
        <div class="card">
            <img src="resim/anasayfa2ktu.jpg" alt="Trafik İşaretleri Simgesi">
            <h3>Trafik İşaretleri</h3>
            <p>Yol işaretlerini tanı, doğru tepki ver.</p>
        </div>
    </a>
    
    <a href="trafik-cezalari.php" class="card-link">
        <div class="card">
            <img src="resim/anasayfa3ktu.jpg" alt="Trafik Cezaları Simgesi">
            <h3>Trafik Cezaları</h3>
            <p>Kurallara uymamanın sonuçlarını öğren, bilinçli ol.</p>
        </div>
    </a>
        </div> 
    </section>

    <footer>
        <p>© 2025 Trafik Kuralları Web Sitesi | Tüm Hakları Saklıdır</p>
    </footer>

</body>
</html>