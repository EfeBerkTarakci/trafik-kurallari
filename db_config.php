<?php
$servername = "localhost"; // Genellikle "localhost"
$username = "root";        // phpMyAdmin kullanıcı adınız
$password = "";            // phpMyAdmin şifreniz (Eğer XAMPP/WAMP kullanıyorsanız varsayılan olarak boş olabilir)
$dbname = "trafik_db";     // Oluşturduğunuz veritabanı adı

// MySQLi ile bağlantı oluşturma
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı kontrol etme
if ($conn->connect_error) {
    // Eğer bağlantı kurulamazsa hatayı durdur
    die("Veritabanı Bağlantı Hatası: " . $conn->connect_error);
}
// else, bağlantı başarılı.
?>