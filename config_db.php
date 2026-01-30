<?php
// config_db.php
$host = 'localhost';
$dbname = 'tournoi_db';
$username = 'root'; // Changez selon votre config
$password = '';     // Changez selon votre config

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Active les erreurs PDO pour le débogage
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات (Erreur DB): " . $e->getMessage());
}
?>