let beklemeSuresi = 10000; // 10 saniye (milisaniye cinsinden)
let zamanlayici;

function oturumuKapat() {
    alert("Hareketsizlik nedeniyle oturumunuz kapatılıyor.");
    window.location.href = 'cikis.php'; // Çıkış dosyasına yönlendirir
}

function zamaniSifirla() {
    // Her hareket olduğunda çalışan fonksiyon
    clearTimeout(zamanlayici);
    zamanlayici = setTimeout(oturumuKapat, beklemeSuresi);
}

// Kullanıcı hareketlerini izle
window.onload = zamaniSifirla; // Sayfa yüklendiğinde başla
window.onmousemove = zamaniSifirla; // Fare hareketi
window.onmousedown = zamaniSifirla; // Fare tıklaması
window.onclick = zamaniSifirla;     // Tıklama
window.onkeypress = zamaniSifirla;  // Klavye tuşu
window.onscroll = zamaniSifirla;    // Kaydırma