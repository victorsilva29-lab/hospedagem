<?php
$host = 'sql301.byetcluster.com'; 
$dbname = 'if0_42034944_tiago';    
$user = 'if0_42034944';            
$pass = 'tiga2006franca'; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão online: " . $e->getMessage());
}
?>