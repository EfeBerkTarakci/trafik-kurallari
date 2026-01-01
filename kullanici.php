<?php
session_start();
include("db_config.php"); // Veritabanı bağlantısını ( $conn ) içeri aktarır

if (!isset($_SESSION['user_id'])) {
    header("Location: giris.php"); 
    exit;
}

$user_id = $_SESSION['user_id']; // Giriş yapan kullanıcının ID'si
$user_name = htmlspecialchars($_SESSION['user_name']);
$user_email = htmlspecialchars($_SESSION['user_email']);

// Kullanıcının kendi test sonuçlarını veritabanından çekiyoruz
// Sorguda $conn kullanılmıştır çünkü db_config.php'de öyle tanımlıdır
$sorgu = "SELECT * FROM test_sonuclari WHERE user_id = '$user_id' ORDER BY tarih DESC";
$sonuclar = $conn->query($sorgu);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kullanıcı Profili | Trafik Kuralları</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/png" href="resim/Başlıksız-2.png">
  <style>
    html, body { height: 100%; margin: 0; display: flex; flex-direction: column; }
    .page-content, .info { flex: 1 0 auto; }
    footer { flex-shrink: 0; background-color: #d32f2f !important; color: white !important; text-align: center; padding: 20px 0; width: 100%; margin-top: auto; box-shadow: 0 -2px 10px rgba(0,0,0,0.1); }
    footer p { margin: 0; font-size: 14px; font-weight: bold; }
  </style>
</head>
<body>
  <header>
    <div class="logo">
        <a href="index.php"><img src="resim/Başlıksız-1.png" alt="Trafik Kuralları Logo" style="height: 80px; vertical-align: middle;"></a>
    </div>
    <nav>
      <ul>
        <li><a href="index.php">Ana Sayfa</a></li>
        <li><a href="kullanici.php" class="active">Kullanıcı</a></li>
        <li><a href="trafik-kurallari.php">Trafik Kuralları</a></li>
        <li><a href="trafik-isaretleri.php">Trafik İşaretleri</a></li>
        <li><a href="trafik-cezalari.php">Trafik Cezaları</a></li>
        <li><a href="egitim-testi.php">Eğitim Testi</a></li>
      </ul>
    </nav>
  </header>

  <section class="page-content">
    <h1>Kullanıcı Profili 👤</h1>
    <div id="userInfo" class="user-card">
        <h2>👋 Hoş Geldin, <?php echo $user_name; ?></h2>
        <p><strong>E-posta:</strong> <?php echo $user_email; ?></p>
        <p>Güvenli sürüş için bilgi ve bilincini test etme vakti.</p>
        <a href="egitim-testi.php" class="btn" style="margin-right: 15px;">🚀 Eğitime Başla!</a>
        <a href="cikis.php" id="logoutBtn" class="btn">Çıkış Yap</a>
    </div>
  </section>
<div class="user-results">
    <h2>Geçmiş Test Sonuçların</h2>
    <table border="1" style="width:100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background-color: #d32f2f; color: white;">
                <th>Kullanıcı</th>
                <th>Test Adı</th>
                <th>Doğru/Toplam</th>
                <th>Başarı Puanı</th>
                <th>Tarih</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($sonuclar && $sonuclar->num_rows > 0): ?>
                <?php while($row = $sonuclar->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $user_name; ?></td> <td><?php echo htmlspecialchars($row['test_adi']); ?></td>
                        <td><?php echo $row['dogru_sayisi'] . " / " . $row['toplam_soru']; ?></td>
                        <td>%<?php echo $row['puan']; ?></td>
                        <td><?php echo $row['tarih']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Henüz tamamlanmış bir testiniz bulunmuyor.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>  

  <footer>
    <p>© 2025 Trafik Kuralları Web Sitesi | Tüm Hakları Saklıdır</p>
  </footer>
  <script src="oturum_kontrol.js"></script>
</body>
</html>