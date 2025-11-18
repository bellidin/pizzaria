<?php
// Inicia a sessão para verificar se o usuário está autenticado
session_start();

// Se não houver usuário logado, redireciona para a página de login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

// Inclui o arquivo de configuração para conexão com o banco de dados
include 'config.php';

// Recebe o ID da pizza via GET
$id = $_GET['id'] ?? 0;

if ($id > 0) {
    // Prepara uma consulta segura para deletar a pizza
    $stmt = $conn->prepare("DELETE FROM pizzas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Redireciona para a lista de pizzas
header("Location: pizzas.php");
exit();
?>
