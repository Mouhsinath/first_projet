<?php
$host = "localhost";
$user = "root";
$password = ""; // À modifier selon ton environnement
$dbname = "aidez moi";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Échec de connexion : " . $conn->connect_error);
}
?>
