<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trafik İşaretleri</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/png" href="resim/Başlıksız-2.png">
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
        <li><a href="trafik-isaretleri.php" class="active">Trafik İşaretleri</a></li>
        <li><a href="trafik-cezalari.php">Trafik Cezaları</a></li>
        <li><a href="egitim-testi.php">Eğitim Testi</a></li>
      </ul>
    </nav>
  </header>

  <section class="page-content">
    <header class="baslik-alani">
        <div class="slogan">Trafik levhalarını hafife alma, onlar birer hayat kurtarıyor, bunu unutma.!!!</div>
    </header>
    
    <h1>Trafik İşaretleri</h1>

    <section class="bilgi-alani">
    <ul class="renk-listesi">
        <li class="beyaz">⚪ <strong>Beyaz:</strong> Genel Bilgi</li>
        <li class="sari">⚠️ <strong>Sarı:</strong> Uyarı İşaretleri</li>
        <li class="kirmizi">🔴 <strong>Kırmızı:</strong> Yasaklayıcı İşaretler</li>
        <li class="mavi">🔵 <strong>Mavi:</strong> Emredici İşaretler</li>
        <li class="bilgi">ℹ️ <strong>Ünlem:</strong> Bilgi İşaretleri</li>
    </ul>

    <div style="text-align: center; margin: 20px 0;">
        <img src="resim/anasayfa1ktu.jpg" alt="Trafik İşaretleri Genel Görsel" style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    </div>

    <h2>⚪ Trafik İşaretleri Nedir?</h2>
    <p>
        Trafik işaretleri; sürücülerin, yayaların ve yolcuların güvenli bir şekilde
        hareket etmesini sağlamak amacıyla kullanılan görsel uyarı ve bilgilendirme
        levhalarıdır.
    </p>
    <p>
        Bu işaretler, yol üzerindeki tehlikeleri önceden bildirir, trafik kurallarını
        hatırlatır ve kazaların azaltılmasına yardımcı olur.
    </p>
</section>

    <!-- 🚨 UYARI İŞARETLERİ -->
    <h2 class="category-title">⚠️ Uyarı İşaretleri</h2>
    <div class="cards">

        <div class="card">
            <img src="resim/yaya_gecidi.jpg" alt="Yaya Geçidi">
            <h3>Yaya Geçidi</h3>
            <p>Yayaların geçiş hakkına sahip olduğu alanı gösterir.</p>
        </div>

        <div class="card">
            <img src="resim/okul_gecidi.jpg" alt="Okul Geçidi">
            <h3>Okul Geçidi</h3>
            <p>Okul çevresinde yaya geçidi bulunduğunu bildirir.</p>
        </div>

        <div class="card">
            <img src="resim/tehlikeli_viraj.jpg" alt="Tehlikeli Viraj">
            <h3>Tehlikeli Viraj</h3>
            <p>İleride keskin viraj bulunduğunu bildirir.</p>
        </div>

        <div class="card">
            <img src="resim/kaygan_yol.jpg" alt="Kaygan Yol">
            <h3>Kaygan Yol</h3>
            <p>Yağışlı havalarda yolun kaygan olabileceğini bildirir.</p>
        </div>

        <div class="card">
            <img src="resim/daralan_yol.jpg" alt="Daralan Yol">
            <h3>Daralan Yol</h3>
            <p>Yolun ileride daralacağını gösterir.</p>
        </div>

        <div class="card">
            <img src="resim/iki_yonlu_yol.jpg" alt="İki Yönlü Yol">
            <h3>İki Yönlü Yol</h3>
            <p>Yolun iki yönlü olduğunu bildirir.</p>
        </div>

        <div class="card">
            <img src="resim/hemzemin_gecit.jpg" alt="Hemzemin Geçit">
            <h3>Hemzemin Geçit</h3>
            <p>Tren yolu geçidi bulunduğunu belirtir.</p>
        </div>

        <div class="card">
            <img src="resim/yol_calismasi.jpg" alt="Yol Çalışması">
            <h3>Yol Çalışması</h3>
            <p>Yolda bakım çalışması yapıldığını bildirir.</p>
        </div>

        <div class="card">
            <img src="resim/hayvan_cikabilir.jpg" alt="Hayvan Çıkabilir">
            <h3>Hayvan Çıkabilir</h3>
            <p>Yola hayvan çıkabileceğini bildirir.</p>
        </div>
<div class="card">
    <img src="resim/kontrollu_demiryolu_gecidi.jpg" alt="Kontrollü Demiryolu Geçidi">
    <h3>Kontrollü Demiryolu Geçidi</h3>
    <p>Bariyerli ve sinyalli demiryolu geçidi bulunduğunu bildirir.</p>
</div>
    </div>


    <!-- ⛔ YASAKLAYICI İŞARETLER -->
    <h2 class="category-title">⛔ Yasaklayıcı İşaretler</h2>
    <div class="cards">

        <div class="card">
            <img src="resim/dur2.jpg" alt="Dur">
            <h3>Dur</h3>
            <p>Sürücülerin tamamen durmasını zorunlu kılar.</p>
        </div>

        <div class="card">
            <img src="resim/girilmez.jpg" alt="Girilmez">
            <h3>Girilmez</h3>
            <p>Bu yola araç girişi yasaktır.</p>
        </div>

        <div class="card">
            <img src="resim/park_yasak.jpg" alt="Park Yasak">
            <h3>Park Yasak</h3>
            <p>Belirtilen alanda park etmek yasaktır.</p>
        </div>

        <div class="card">
            <img src="resim/saga_donulmez.jpg" alt="Sağa Dönülmez">
            <h3>Sağa Dönülmez</h3>
            <p>Sağa dönüş yapılmasının yasak olduğunu bildirir.</p>
        </div>

        <div class="card">
            <img src="resim/sola_donulmez.jpg" alt="Sola Dönülmez">
            <h3>Sola Dönülmez</h3>
            <p>Sola dönüş yapılmasının yasak olduğunu bildirir.</p>
        </div>

        <div class="card">
            <img src="resim/hiz_siniri.jpg" alt="Hız Sınırı">
            <h3>Hız Sınırı</h3>
            <p>Uyulması gereken azami hız limitini belirtir.</p>
        </div>

        <div class="card">
            <img src="resim/u_donusu_yasak.jpg" alt="U Dönüşü Yasak">
            <h3>U Dönüşü Yasak</h3>
            <p>Bu noktada U dönüşü yasaktır.</p>
        </div>

        <div class="card">
            <img src="resim/sollama_sayak.jpg" alt="Sollama Yasak">
            <h3>Sollama Yasak</h3>
            <p>Bu yolda sollama yapılamaz.</p>
        </div>
<div class="card">
    <img src="resim/otobus_giremez.jpg" alt="Otobüs Yolu">
    <h3>Otobüs giremez</h3>
    <p>Sadece otobüslerin giremeyeceği yol.</p>
</div>
    </div>

    <!-- 🔵 EMREDİCİ İŞARETLER -->
    <h2 class="category-title">🔵 Emredici İşaretler</h2>
    <div class="cards">

        <div class="card">
            <img src="resim/saga_mecburi_yon.jpg" alt="Sağa Mecburi Yön">
            <h3>Sağa Mecburi Yön</h3>
            <p>Yalnızca sağa dönüş yapılmalıdır.</p>
        </div>

        <div class="card">
            <img src="resim/sola_mecburi_yon.jpg" alt="Sola Mecburi Yön">
            <h3>Sola Mecburi Yön</h3>
            <p>Yalnızca sola dönüş yapılmalıdır.</p>
        </div>

        <div class="card">
            <img src="resim/ileri_mecburi_yon.jpg" alt="İleri Mecburi Yön">
            <h3>İleri Mecburi Yön</h3>
            <p>Sadece ileri yönde gidilmelidir.</p>
        </div>

        <div class="card">
            <img src="resim/bisiklet_yolu.jpg" alt="Bisiklet Yolu">
            <h3>Bisiklet Yolu</h3>
            <p>Bisikletlilere ayrılmış yol.</p>
        </div>
    </div>

    <!-- ℹ️ BİLGİ İŞARETLERİ -->
    <h2 class="category-title">ℹ️ Bilgi İşaretleri</h2>
    <div class="cards">

        <div class="card">
            <img src="resim/yol_ver.jpg" alt="Yol Ver">
            <h3>Yol Ver</h3>
            <p>Geçiş önceliğinin diğer araçlarda olduğunu bildirir.</p>
        </div>

        <div class="card">
            <img src="resim/ana_yol.jpg" alt="Ana Yol">
            <h3>Ana Yol</h3>
            <p>Bu yolun ana yol olduğunu belirtir.</p>
        </div>

        <div class="card">
            <img src="resim/isikli_isaret.jpg" alt="Işıklı İşaret">
            <h3>Işıklı İşaret</h3>
            <p>Trafiğin ışıklarla düzenlendiğini gösterir.</p>
        </div>

        <div class="card">
            <img src="resim/durak.jpg" alt="Durak">
            <h3>Durak</h3>
            <p>Toplu taşıma durağını gösterir.</p>
        </div>

        <div class="card">
            <img src="resim/engelli_park_yeri.jpg" alt="Engelli Park">
            <h3>Engelli Park Yeri</h3>
            <p>Engellilere ayrılmış park alanı.</p>
        </div>

        <div class="card">
            <img src="resim/hastane.jpg" alt="Hastane">
            <h3>Hastane</h3>
            <p>Yakında hastane bulunduğunu gösterir.</p>
        </div>

        <div class="card">
            <img src="resim/otopark.jpg" alt="Otopark">
            <h3>Otopark</h3>
            <p>Araç park alanı bulunduğunu gösterir.</p>
        </div>

        <div class="card">
            <img src="resim/benzin_istasyonu.jpg" alt="Benzin İstasyonu">
            <h3>Benzin İstasyonu</h3>
            <p>Yakıt istasyonu bulunduğunu bildirir.</p>
        </div>
<div class="card">
    <img src="resim/gecme_yasagi_sonu.jpg" alt="Geçme Yasağı Sonu">
    <h3>Geçme Yasağı Sonu</h3>
    <p>Sollama yasağının sona erdiğini bildirir.</p>
</div>
<div class="card">
    <img src="resim/azami_hiz_sonu.jpg" alt="Azami Hız Sonu">
    <h3>Azami Hız Sonu</h3>
    <p>Belirtilen hız sınırının sona erdiğini gösterir.</p>
</div>
<div class="card">
    <img src="resim/ilk_yardim.jpg" alt="İlk Yardım">
    <h3>İlk Yardım</h3>
    <p>İlk yardım hizmeti bulunan yeri gösterir.</p>
</div>
<div class="card">
    <img src="resim/telefon.jpg" alt="Telefon">
    <h3>Telefon</h3>
    <p>Acil durumlar için telefon bulunduğunu bildirir.</p>
</div>
    </div>
</section>


  <footer>
    <p>© 2025 Trafik Kuralları Web Sitesi | Tüm Hakları Saklıdır</p>
  </footer>
</body>
</html>
