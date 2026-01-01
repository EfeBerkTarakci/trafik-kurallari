<?php
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trafik Kuralları</title>
  <link rel="stylesheet" href="style.css">
  
  <link rel="icon" type="image/png" href="resim/Başlıksız-2.png">
    
  <link rel="stylesheet" href="style.css">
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
        <li><a href="trafik-kurallari.php" class="active">Trafik Kuralları</a></li>
        <li><a href="trafik-isaretleri.php">Trafik İşaretleri</a></li>
        <li><a href="trafik-cezalari.php">Trafik Cezaları</a></li>
        <li><a href="egitim-testi.php">Eğitim Testi</a></li>
      </ul>
    </nav>
  </header>

  <head>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f2f2;
        }

        h1 {
            text-align: center;
            margin: 30px 0;
            color: #333;
        }

        /* Kartları tutan alan */
        .kart-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            padding: 20px;
        }

        /* Kart dış yapı */
        .kart {
            width: 250px;
            height: 180px;
            perspective: 1000px;
        }

        /* Kart iç yapı */
        .kart-ic {
            width: 100%;
            height: 100%;
            position: relative;
            transition: transform 0.7s;
            transform-style: preserve-3d;
        }

        .kart:hover .kart-ic {
            transform: rotateY(180deg);
        }

        /* Ön ve arka yüz */
        .kart-on,
        .kart-arka {
            width: 100%;
            height: 100%;
            position: absolute;
            backface-visibility: hidden;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            box-sizing: border-box;
            text-align: center;
        }

        /* Ön yüz */
        .kart-on {
            background: #0d6efd;
            color: white;
            font-size: 18px;
            font-weight: bold;
        }

        /* Arka yüz */
        .kart-arka {
            background: #ffffff;
            color: #333;
            transform: rotateY(180deg);
            font-size: 14px;
            line-height: 1.5;
        }
.kart-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 25px;
    padding: 30px;
    max-width: 12000px;
    margin: auto;
}

    </style>
</head>
<body>



  <section class="page-content">
<h1>🚦 Trafik Kuralları</h1>
<h2 class="kategori-baslik">🚗 Sürücüler İçin Trafik Kuralları</h2>
<div class="kart-container">

    <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">
                Hız Sınırına Uyma
            </div>
            <div class="kart-arka">
                Yerleşim yeri içinde ve dışında belirlenen hız sınırlarını aşmak
                kazalara sebep olur ve trafik cezası uygulanır.
            </div>
        </div>
    </div>
<div class="kart">
        <div class="kart-ic">
            <div class="kart-on">
                Emniyet Kemeri
            </div>
            <div class="kart-arka">
                Sürücü ve yolcular emniyet kemeri takmak zorundadır.
                Takmayanlara idari para cezası uygulanır.
            </div>
        </div>
    </div>

    <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">
                Kırmızı Işık
            </div>
            <div class="kart-arka">
                Kırmızı ışıkta geçmek hem sürücünün hem yayaların
                hayatını tehlikeye atar ve ağır cezası vardır.
            </div>
        </div>
    </div>

    <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">
                Alkollü Araç Kullanma
            </div>
            <div class="kart-arka">
                Belirlenen promil sınırının üzerinde alkolle araç kullanmak
                ehliyete el konulmasına kadar varan cezalar doğurur.
            </div>
        </div>
    </div>

    <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">
                Cep Telefonu
            </div>
            <div class="kart-arka">
                Seyir halindeyken cep telefonu ile konuşmak veya mesajlaşmak
                yasaktır ve trafik cezası uygulanır.
            </div>
        </div>
    </div>
<div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Muayenesiz Araç</div>
            <div class="kart-arka">
                Araç muayenesi olmayan araçlar trafikten men edilir.
            </div>
        </div>
    </div>
    <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Sinyal Kullanımı</div>
            <div class="kart-arka">
                Dönüşlerde sinyal vermemek trafik ihlali sayılır.
            </div>
        </div>
    </div>
  <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Ehliyetsiz Sürüş</div>
            <div class="kart-arka">
                Ehliyetsiz araç kullanmak yüksek para cezası
                ve trafikten men sebebidir.
            </div>
        </div>
    </div>
<div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Takip Mesafesi</div>
            <div class="kart-arka">
                Öndeki araçla güvenli takip mesafesi bırakmak zorunludur.
            </div>
        </div>
    </div>
<div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Uyuşturucu Etkisi Altında Sürüş</div>
            <div class="kart-arka">
                Uyuşturucu veya uyarıcı madde etkisi altında araç kullanmak kesinlikle yasaktır.
            </div>
        </div>
    </div>
<div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Hatalı Sollama</div>      
            <div class="kart-arka">
                Görüşün yetersiz olduğu yerlerde sollama yapmak kazaya sebep olur.
            </div>
        </div>
    </div>
</div>


<h2 class="kategori-baslik">🚶 Yayalar İçin Trafik Kuralları</h2>
<div class="kart-container">
 <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Yaya Geçidi</div>
            <div class="kart-arka">
                Yayalar geçitleri kullanmalı, sürücüler yayalara yol vermelidir.
            </div>
        </div>
    </div>
 <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Kırmızı Işık Yaya</div>
            <div class="kart-arka">
                Yayalar kırmızı ışıkta yola çıkmamalıdır.
            </div>
        </div>
    </div>
 <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Alt Geçit</div>
            <div class="kart-arka">
                Alt ve üst geçit bulunan yerlerde yoldan geçmek yasaktır.
            </div>
        </div>
    </div>
</div>

<h2 class="kategori-baslik">🏍️ Motosiklet & Bisiklet Kuralları</h2>
<div class="kart-container">

<div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Kask Kullanımı</div>
            <div class="kart-arka">
                Motosiklet sürücüleri ve yolcuları kask takmak zorundadır.
            </div>
        </div>
    </div>

    <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Reflektör</div>
            <div class="kart-arka">
                Gece sürüşlerinde reflektörlü ekipman kullanımı zorunludur.
            </div>
        </div>
    </div>

    <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Şerit İhlali Motorsiklet Bisiklet</div>
            <div class="kart-arka">
                Bisikletliler araç şeritlerini ihlal edemez.
            </div>
        </div>
    </div>
</div>

<h2 class="kategori-baslik">🅿️ Park Ve Durma</h2>
<div class="kart-container">

<div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Hatalı Park</div>
            <div class="kart-arka">
                Engelli yolu, yaya geçidi ve yasak alanlara park etmek yasaktır.
            </div>
        </div>
    </div>
<div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Yaya Geçidine Park</div>      
            <div class="kart-arka">
            Yaya geçitlerine park etmek yayaların geçişini engeller.
            </div>
        </div>
    </div>
 <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Duraklara Park Etme</div>      
            <div class="kart-arka">
            Otobüs ve minibüs duraklarına park etmek yasaktır.
            </div>
        </div>
    </div>
   </div>

<h2 class="kategori-baslik">🚧 Diğer Önemli Kurallar</h2>
<div class="kart-container">

<div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Ses ve Işık Donanımı</div>      
            <div class="kart-arka">
           Araçlarda mevzuata aykırı ışık ve siren kullanımı yasaktır.
            </div>
        </div>
    </div>
 <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Yük Taşıma Kuralları</div>      
            <div class="kart-arka">
          Araç üzerinde taşınan yükler düşmeyecek şekilde sabitlenmelidir.
            </div>
        </div>
    </div>
 <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Trafik Görevlisine Uymama</div>      
            <div class="kart-arka">
          Trafik polisinin ve görevlilerin talimatlarına uymak zorunludur.
            </div>
        </div>
    </div>
 <div class="kart">
        <div class="kart-ic">
            <div class="kart-on">Tescilsiz Araç Kullanımı</div>      
            <div class="kart-arka">
                Tescili yapılmamış araçla trafiğe çıkmak yasaktır.
            </div>
        </div>
    </div>
</div> </section> <footer>
    <p>© 2025 Trafik Kuralları Web Sitesi | Tüm Hakları Saklıdır</p>
</footer>

</body>
</html>