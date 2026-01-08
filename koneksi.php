<?php
date_default_timezone_set('Asia/Jakarta');

$servername = 'localhost';
$username = 'root';
$password = '';
$db = 'tugas_pbw';

$conn = new mysqli($servername, $username, $password, $db);

if ($conn->connect_error) {
    die('Connection Failed : '. $conn->connect_error);
}

//echo'Connectedd Successfully<hr>';
?>