<?php
session_start();

$host = 'localhost';
$db   = 'flowerfusion';   // magaca DB-gaaga
$user = 'root';             // default user for XAMPP
$pass = '';                 // empty password for XAMPP

try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("DB Connection failed: " . $e->getMessage());
}
