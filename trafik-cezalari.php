<?php
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trafik Cezaları</title>
  <link rel="stylesheet" href="style.css">
  
  <link rel="icon" type="image/png" href="resim/Başlıksız-2.png">
  <style>
    /* Trafik Cezaları Tablo Tasarımı */
.table-container {
    overflow-x: auto; /* Mobilde tablonun kaydırılabilmesini sağlar */
    margin-top: 20px;
}

.ceza-tablosu {
    width: 100%;
    border-collapse: collapse;
    margin: 25px 0;
    font-size: 0.95em;
    min-width: 400px;
    border-radius: 8px 8px 0 0;
    overflow: hidden;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
}

.ceza-tablosu thead tr {
    background-color: #d32f2f;
    color: #ffffff;
    text-align: left;
    font-weight: bold;
}

.ceza-tablosu th,
.ceza-tablosu td {
    padding: 15px 20px;
    border-bottom: 1px solid #dddddd;
}

.ceza-tablosu tbody tr:nth-of-type(even) {
    background-color: #f3f3f3; /* Satırları ayırt etmek için açık gri */
}

.ceza-tablosu tbody tr:last-of-type {
    border-bottom: 2px solid #d32f2f;
}

.ceza-tablosu tbody tr:hover {
    background-color: #fff9c4; /* Mouse ile üzerine gelince vurgu */
    transition: 0.3s;
}

.ceza-tablosu td strong {
    color: #d32f2f;
}
body { 
font-family: Arial, sans-serif; 
background-color: 
#f2f2f2; margin: 0; 
padding: 0; 
}
 header { 
 background-color: #d32f2f; 
 color: white; 
 padding: 20px; 
 text-align: center; 
 } 
.container { 
max-width: 800px; 
margin: 30px auto; 
background-color: white; 
padding: 20px; 
border-radius: 8px; 
}
 table { 
 width: 100%; 
 border-collapse: collapse; 
 margin-top: 20px; 
 } th,
 td { 
 border: 1px solid #ddd; 
 padding: 12px; text-align: left; 
 } 
 th { 
 background-color: #f44336; 
 color: white; 
 }
 footer { 
 text-align: center; 
 padding: 10px; 
 background-color: #d32f2f; 
 color: white; 
 margin-top: 30px; 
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
        <li><a href="trafik-kurallari.php">Trafik Kuralları</a></li>
        <li><a href="trafik-isaretleri.php">Trafik İşaretleri</a></li>
        <li><a href="trafik-cezalari.php" class="active">Trafik Cezaları</a></li>
        <li><a href="egitim-testi.php">Eğitim Testi</a></li>
      </ul>
    </nav>
  </header>
  <section class="page-content">
   <header class="baslik-alani">
    <div class="slogan">Aracınızı kaderiniz değil, bilginiz yönetsin.!!!</div>
</header>
  <section class="page-content">
  <h1 style="text-align:center;">TRAFİK PARA CEZALARI</h1>
  <table class="ceza-tablosu">
    <thead>
      <tr>
        <th>İhlal Türü</th>
        <th>Ceza Tutarı (₺)</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>Emniyet kemeri takmamak</td><td><strong>993</strong></td></tr>
      <tr><td>Hız sınırını aşmak (10-30%)</td><td><strong>1.506</strong></td></tr>
      <tr><td>Hız sınırını aşmak (30-50%)</td><td><strong>4.512</strong></td></tr>
      <tr><td>Hız sınırını aşmak (%50+)</td><td><strong>9.268</strong></td></tr>
      <tr><td>Kırmızı ışıkta geçmek</td><td><strong>2.167</strong></td></tr>
      <tr><td>Alkollü araç kullanmak (ilk defa)</td><td><strong>9.267</strong></td></tr>
      <tr><td>Alkollü araç kullanmak (ikinci defa)</td><td><strong>11.622</strong></td></tr>
      <tr><td>Alkollü araç kullanmak (üçüncü defa+)</td><td><strong>18.677</strong></td></tr>
      <tr><td>Ehliyetsiz araç kullanmak</td><td><strong>18.677</strong></td></tr>
      <tr><td>Emniyet şeridini ihlal etmek</td><td><strong>9.267</strong></td></tr>
      <tr><td>Seyir halinde telefonla konuşmak</td><td><strong>1.506</strong></td></tr>
      <tr><td>Muayenesiz araç kullanmak</td><td><strong>1.506</strong></td></tr>
      <tr><td>Sigortasız araç kullanmak</td><td><strong>1.506</strong></td></tr>
      <tr><td>Plakasız araç kullanmak</td><td><strong>6.440</strong></td></tr>
      <tr><td>Drift yapmak</td><td><strong>32.234</strong></td></tr>
      <tr><td>Trafik işaretlerine uymamak</td><td><strong>1.506</strong></td></tr>
      <tr><td>Yasak yerde park etmek</td><td><strong>690</strong></td></tr>
      <tr><td>Yayaya yol vermemek</td><td><strong>1.506</strong></td></tr>
      <tr><td>Çakar ya da siren kullanma cezası</td><td><strong>9.268</strong></td></tr>
      <tr><td>Engelli yerine park etme cezası</td><td><strong>1.986</strong></td></tr>
      <tr><td>Sahte plaka kullanma cezası</td><td><strong>46.302</strong></td></tr>
      <tr><td>Takip mesafesine uymama cezası</td><td><strong>993</strong></td></tr>
      <tr><td>Uyuşturucu etkisinde araç kullanma</td><td><strong>47.842</strong></td></tr>
    <img src="resim/ceza.jpg" alt="Resim">
	</tbody>
  </table>
</section>
<img src="resim/ceza1.jpg" alt="Resim">

<section class="page-content">
  <h1 style="text-align:center;">TRAFİK CEZASI YAPTIRIMLARI VE PUANLARI</h1>
  <table class="ceza-tablosu">
    <thead>
      <tr>
        <th>İhlal Türü</th>
        <th>Uygulanacak Yaptırım / Ceza Puanı</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>Emniyet kemeri takmamak</td><td>15 Ceza Puanı</td></tr>
      <tr><td>Hız sınırını aşmak (%10 - %30)</td><td>10 Ceza Puanı</td></tr>
      <tr><td>Hız sınırını aşmak (%30 - %50)</td><td>15 Ceza Puanı</td></tr>
      <tr><td>Hız sınırını aşmak (%50+)</td><td>15 Ceza Puanı + Sürücü Belgesi Geri Alınabilir</td></tr>
      <tr><td>Kırmızı ışıkta geçmek</td><td>20 Ceza Puanı</td></tr>
      <tr><td>Alkollü araç kullanmak (1. Sefer)</td><td>20 Ceza Puanı + 6 Ay Ehliyet Geri Alınma</td></tr>
      <tr><td>Alkollü araç kullanmak (2. Sefer)</td><td>20 Ceza Puanı + 2 Yıl Ehliyet Geri Alınma</td></tr>
      <tr><td>Alkollü araç kullanmak (3. Sefer+)</td><td>20 Ceza Puanı + 5 Yıl Ehliyet Geri Alınma + Psikoteknik Değerlendirme</td></tr>
      <tr><td>Ehliyetsiz araç kullanmak</td><td>Araç Trafikten Men Edilir + Adli İşlem</td></tr>
      <tr><td>Emniyet şeridini ihlal etmek</td><td>20 Ceza Puanı</td></tr>
      <tr><td>Seyir halinde telefonla konuşmak</td><td>10 Ceza Puanı</td></tr>
      <tr><td>Muayenesiz araç kullanmak</td><td>10 Ceza Puanı + Araç Trafikten Men (Süre Verilir)</td></tr>
      <tr><td>Sigortasız araç kullanmak</td><td>Araç Trafikten Men Edilir</td></tr>
      <tr><td>Plakasız araç kullanmak</td><td>Araç Trafikten Men Edilir</td></tr>
      <tr><td>Drift yapmak</td><td>60 Gün Ehliyete El Konulma + Araç 60 Gün Men</td></tr>
      <tr><td>Trafik işaretlerine uymamak</td><td>20 Ceza Puanı</td></tr>
      <tr><td>Yasak yerde park etmek</td><td>10 Ceza Puanı + Araç Çekilebilir</td></tr>
      <tr><td>Hatalı sollama yapmak</td><td>20 Ceza Puanı</td></tr>
      <tr><td>Yayaya yol vermemek</td><td>20 Ceza Puanı</td></tr>
      <tr><td>Alkol/Uyuşturucu testini kabul etmemek</td><td>2 Yıl Ehliyet Geri Alınma + Araç Men</td></tr>
      <tr><td>Çakar ya da siren kullanmak</td><td>Araç Trafikten Men + Cihazlara El Konulması</td></tr>
      <tr><td>Engelli yerine park etmek</td><td>15 Ceza Puanı</td></tr>
      <tr><td>Takip mesafesine uymamak</td><td>20 Ceza Puanı</td></tr>
      <tr><td>Uyuşturucu etkisinde araç kullanma</td><td>5 Yıl Ehliyet Geri Alınma + Adli Para Cezası</td></tr>
    </tbody>
  </table>
</section>
</section>
  <footer>
    <p>© 2025 Trafik Kuralları Web Sitesi | Tüm Hakları Saklıdır</p>
  </footer>

</body>
</html>
