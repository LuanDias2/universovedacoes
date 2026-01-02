<?php
session_start();
require_once '../includes/conexao.php';

if (!isset($_SESSION['logado']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

try {
    $sql_arquivos = "SELECT caminho_arquivo FROM midias WHERE produto_id = :id";
    $stmt = $pdo->prepare($sql_arquivos);
    $stmt->execute([':id' => $id]);
    $arquivos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($arquivos as $arquivo) {
        $caminho_completo = "../uploads/" . $arquivo['caminho_arquivo'];
        if (file_exists($caminho_completo)) {
            unlink($caminho_completo); 
        }
    }

    $sql_delete = "DELETE FROM produtos WHERE id = :id";
    $stmt_delete = $pdo->prepare($sql_delete);
    $stmt_delete->execute([':id' => $id]);

    header("Location: listar_produtos.php?msg=sucesso");

} catch (PDOException $e) {
    die("Erro ao excluir: " . $e->getMessage());
}
?>