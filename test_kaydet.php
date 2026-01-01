<?php
session_start();
include("db_config.php"); // $conn değişkenini buradan alır

if (isset($_SESSION['user_id']) && isset($_POST['score'])) {
    $user_id = $_SESSION['user_id']; // Giriş yapan kullanıcının ID'si
    $test_adi = $_POST['test_adi'];
    $score = intval($_POST['score']);
    $total = intval($_POST['total']);
    $percent = intval($_POST['percent']);

    // Sorguyu hazırlarken $conn kullanıyoruz
    $stmt = $conn->prepare("INSERT INTO test_sonuclari (user_id, test_adi, dogru_sayisi, toplam_soru, puan) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isiii", $user_id, $test_adi, $score, $total, $percent);
    
    if ($stmt->execute()) {
        echo "Başarıyla kaydedildi.";
    } else {
        echo "Hata: " . $conn->error;
    }
    $stmt->close();
}
?>