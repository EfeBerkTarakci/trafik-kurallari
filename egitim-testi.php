<?php
session_start();

// PHP tarafındaki 10 saniyelik katı kısıtlamayı kaldırdık. 
if (!isset($_SESSION['user_id'])) {
    header("Location: giris.php"); 
    exit;
}

$user_name = htmlspecialchars($_SESSION['user_name']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eğitim Testi | Trafik Kuralları</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/png" href="resim/Başlıksız-2.png">
  <style>
    /* MEVCUT STİLLERİNİZ AYNI ŞEKİLDE KORUNDU */
    .page-content { max-width: 800px; margin: 40px auto; padding: 30px; background-color: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    .category-container { display: flex; flex-direction: column; gap: 15px; margin-top: 20px; }
    .cat-card { background: #f9f9f9; border: 2px solid #d32f2f; padding: 15px 20px; border-radius: 10px; cursor: pointer; transition: all 0.3s ease; text-align: center; width: 100%; box-sizing: border-box; }
    .cat-card:hover { background: #d32f2f; color: white; transform: translateY(-5px); }
    .question { background-color: #f9f9f9; border: 1px solid #ddd; border-left: 5px solid #d32f2f; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
    label { display: block; margin-bottom: 8px; cursor: pointer; padding: 5px; border-radius: 4px; }
    label:hover { background-color: #eee; }
    .hidden { display: none; }
    #resultArea { text-align: center; padding: 30px; border: 2px solid #ffeb3b; background-color: #fff3e0; border-radius: 10px; }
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
        <li><a href="kullanici.php">Kullanıcı</a></li>
        <li><a href="trafik-kurallari.php">Trafik Kuralları</a></li>
        <li><a href="trafik-isaretleri.php">Trafik İşaretleri</a></li>
        <li><a href="trafik-cezalari.php">Trafik Cezaları</a></li>
        <li><a href="egitim-testi.php" class="active">Eğitim Testi</a></li>
      </ul>
    </nav>
  </header>

  <section class="page-content">
    <h1 id="mainTitle">Eğitim Testi</h1>
    <p id="mainDesc">Hoş geldin <strong><?php echo $user_name; ?></strong>! Lütfen bir test konusu seç. 📝</p>

    <div id="categoryArea" class="category-container">
      <div class="cat-card" onclick="startQuiz('kurallar')"><h3>🚗 Trafik Kuralları</h3><p>Temel sürüş kuralları</p></div>
      <div class="cat-card" onclick="startQuiz('isaretler')"><h3>🛑 Trafik İşaretleri</h3><p>Levhalar ve anlamları</p></div>
      <div class="cat-card" onclick="startQuiz('cezalar')"><h3>⚖️ Trafik Cezaları</h3><p>Yasal sorumluluklar</p></div>
      <div class="cat-card" onclick="startQuiz('karisik1')"><h3>🌀 Karışık Test 1</h3><p>Karma genel bilgiler</p></div>
      <div class="cat-card" onclick="startQuiz('karisik2')"><h3>🌀 Karışık Test 2</h3><p>Karma genel bilgiler</p></div>
    </div>

    <div id="quizArea" class="hidden">
      <form id="quizForm">
        <div id="questionsContainer"></div>
        <button type="submit" class="btn" style="width:100%; cursor:pointer;">Testi Bitir ve Sonucu Gör</button>
      </form>

      <div id="resultArea" class="hidden">
        <h2>Sonuç:</h2>
        <p id="scoreText"></p>
        <button onclick="location.reload()" class="btn" style="cursor:pointer;">Diğer Testlere Geri Dön</button>
        <a href="index.php" class="btn" style="background-color: #333; margin-left: 10px;">Ana Sayfaya Dön</a>
      </div>
    </div>
  </section>

  <footer><p>© 2025 Trafik Kuralları Web Sitesi | Tüm Hakları Saklıdır</p></footer>

  <script>
    // Aktif test ismini tutmak için global değişken
    let currentCategoryTitle = "";

    const quizData = {
      kurallar: {
        title: "Trafik Kuralları Testi",
        questions: [
          { q: "Hız sınırlarına uyulmaması durumunda aşağıdakilerden hangisi gerçekleşir?", a: ["Sadece sözlü uyarı yapılır", "Kazalara sebep olur ve trafik cezası uygulanır", "Ehliyet puanı artar"], c: 1 },
          { q: "Emniyet kemeri kullanımı ile ilgili hangi ifade doğrudur?", a: ["Sadece uzun yolda takılmalıdır", "Sadece sürücü taksa yeterlidir", "Sürücü ve yolcular takmak zorundadır"], c: 2 },
          { q: "Kırmızı ışıkta geçmenin sonucu nedir?", a: ["Hafif kusur sayılır", "Hem hayatı tehlikeye atar hem de ağır cezası vardır", "Sadece akşamları yasaktır"], c: 1 },
          { q: "Seyir halindeyken cep telefonu kullanmakla ilgili kural nedir?", a: ["Sadece mesajlaşmak serbesttir", "Konuşmak ve mesajlaşmak yasaktır", "Hız düşükse kullanılabilir"], c: 1 },
          { q: "Alkollü araç kullanmanın yasal sonucu nedir?", a: ["Hiçbir cezası yoktur", "Sadece para cezası verilir", "Ehliyete el konulmasına kadar varan cezalar doğurur"], c: 2 }
        ]
      },
      isaretler: {
        title: "Trafik İşaretleri Testi",
        questions: [
          { q: "Görseldeki levhanın anlamı nedir?", img: "resim/yaya_gecidi.jpg", a: ["Okul Geçidi", "Yaya Geçidi", "Yol Çalışması"], c: 1 },
          { q: "Bu uyarı levhası neyi bildirir?", img: "resim/kaygan_yol.jpg", a: ["Kaygan Yol", "Gevşek Şev", "Daralan Yol"], c: 0 },
          { q: "Aşağıdaki yasaklayıcı levhanın anlamı nedir?", img: "resim/dur2.jpg", a: ["Girilmez", "Dur", "Park Yasak"], c: 1 },
          { q: "Bu levha neyi zorunlu kılar?", img: "resim/saga_mecburi_yon.jpg", a: ["Sağa Dönülmez", "Sağa Tehlikeli Viraj", "Sağa Mecburi Yön"], c: 2 },
          { q: "Görseldeki bilgi işaretinin anlamı nedir?", img: "resim/engelli_park_yeri.jpg", a: ["Otopark", "Hastane", "Engelli Park Yeri"], c: 2 }
        ]
      },
      cezalar: {
        title: "Trafik Cezaları Testi",
        questions: [
          { q: "Drift yapmanın cezası nedir?", a: ["10 Ceza Puanı", "Sadece para cezası", "60 Gün Ehliyete El Konulma + Araç 60 Gün Men"], c: 2 },
          { q: "Emniyet şeridini ihlal etmenin ceza puanı kaçtır?", a: ["10 Puan", "20 Puan", "50 Puan"], c: 1 },
          { q: "Alkol/Uyuşturucu testini kabul etmemenin sonucu nedir?", a: ["2 Yıl Ehliyet Geri Alınma + Araç Men", "Sadece para cezası", "10 ceza puanı"], c: 0 },
          { q: "Seyir halinde telefonla konuşmanın ceza puanı nedir?", a: ["5 Puan", "10 Puan", "20 Puan"], c: 1 },
          { q: "Çakar ya da siren kullanmanın cezası hangisidir?", a: ["Sadece uyarı", "Araç Trafikten Men + Cihazlara El Konulması", "5 Ceza Puanı"], c: 1 }
        ]
      },
      karisik1: {
        title: "Genel Trafik Bilgisi - Karışık 1",
        questions: [
          { q: "Yerleşim yeri içindeki hız sınırı genel olarak kaçtır?", a: ["30 km/h", "50 km/h", "70 km/h"], c: 1 },
          { q: "Duraklama ve park etme yasak levhası ne renktir?", a: ["Mavi zemin, kırmızı çarpı", "Sarı zemin", "Beyaz zemin"], c: 0 },
          { q: "Ehliyetine el konulan kişi araç kullanırsa ne olur?", a: ["Sadece uyarı", "İdari para cezası", "Hapis cezası"], c: 1 },
          { q: "Geceleri karşıdan araç geliyorsa hangi farlar yakılmalıdır?", a: ["Uzunlar", "Sadece park lambası", "Yakını gösteren farlar"], c: 2 },
          { q: "Trafik kazası sonrası ilk yapılması gereken nedir?", a: ["Hemen kaçmak", "Kaza yerini emniyete almak", "Diğer şoförle kavga etmek"], c: 1 }
        ]
      },
      karisik2: {
        title: "Genel Trafik Bilgisi - Karışık 2",
        questions: [
          { q: "Okul servis araçlarında hangi ışık bulunmalıdır?", a: ["Dur lambası", "Mavi lamba", "Sarı siren"], c: 0 },
          { q: "Yaya yolu olmayan yollarda yayalar nereden yürümeli?", a: ["Yolun ortasından", "Gidiş yönüne göre sol banketten", "Sağ banketten"], c: 1 },
          { q: "Hangi durumda sürücü belgesi süresiz geri alınır?", a: ["Hız sınırı ihlali", "Emniyet kemeri takmama", "Sağlık raporu iptali"], c: 2 },
          { q: "Trafik işaret levhalarına zarar vermenin cezası nedir?", a: ["Ceza yoktur", "Masrafı ödetilir ve para cezası", "Sadece kınama"], c: 1 },
          { q: "U dönüşü yapılamaz levhası neye örnektir?", a: ["Bilgi levhası", "Tehlike levhası", "Yasaklama levhası"], c: 2 }
        ]
      }
    };

    function startQuiz(category) {
      const data = quizData[category];
      currentCategoryTitle = data.title; // DÜZELTME: Seçilen testin adını hafızaya alır
      
      document.getElementById("mainTitle").innerText = data.title;
      document.getElementById("mainDesc").innerText = "Lütfen soruları dikkatlice inceleyin.";
      document.getElementById("categoryArea").classList.add("hidden");
      document.getElementById("quizArea").classList.remove("hidden");
      
      const container = document.getElementById("questionsContainer");
      container.innerHTML = "";

      data.questions.forEach((item, index) => {
        let imageHtml = item.img ? `<div style="margin: 10px 0;"><img src="${item.img}" style="max-height: 120px; border-radius: 5px; border: 1px solid #ddd;"></div>` : "";
        let optionsHtml = item.a.map((opt, i) => `<label><input type="radio" name="q${index}" value="${i === item.c ? 1 : 0}" required> ${opt}</label>`).join("");
        container.innerHTML += `<div class="question"><h3>${index + 1}. ${item.q}</h3>${imageHtml}${optionsHtml}</div>`;
      });
    }

    document.getElementById("quizForm").addEventListener("submit", function(e) {
      e.preventDefault();
      const data = new FormData(this);
      let score = 0;
      let total = 5;

      for (let i = 0; i < total; i++) {
        score += parseInt(data.get(`q${i}`));
      }

      const percent = (score / total) * 100;
      
      // VERİTABANINA KAYDETME - test_kaydet.php'ye gönderir
      fetch('test_kaydet.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `test_adi=${encodeURIComponent(currentCategoryTitle)}&score=${score}&total=${total}&percent=${percent}`
      });

      this.classList.add("hidden");
      document.getElementById("resultArea").classList.remove("hidden");
      document.getElementById("scoreText").innerHTML = `
        Tebrikler!<br><strong>${score} / ${total}</strong> Doğru (${percent}%)
      `;
    });
</script>
<script src="oturum_kontrol.js"></script>
</body>
</html>