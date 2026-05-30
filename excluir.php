<?php
require_once 'config.php';
$id = $_GET['id'] ?? null;

if ($id) {
    try {
        
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        die("Erro ao deletar registro: " . $e->getMessage());
    }
}

header('Location: index.php');
exit;
?>