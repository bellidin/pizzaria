<?php
// Começar a sessão
session_start();

// Se não está logado, vai para o login
if (!isset($_SESSION['usuario'])) { 
    header('Location: login.php'); 
    exit(); 
}

// Conectar no banco
include 'config.php';

// Pegar o ID da pizza que queremos editar
$pizza_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Buscar os dados da pizza
$sql = "SELECT * FROM pizzas WHERE id = $pizza_id";
$resultado = $conn->query($sql);
$pizza = $resultado->fetch_assoc();

// Se não encontrou a pizza, voltar para a lista
if (!$pizza) { 
    header('Location: pizzas.php'); 
    exit(); 
}

// Se o usuário clicou em "Atualizar"
if (isset($_POST['update'])) {
    $nome_pizza = trim($_POST['nome'] ?? '');
    $ingredientes_pizza = trim($_POST['ingredientes'] ?? '');
    $preco_pizza = str_replace(',', '.', trim($_POST['preco'] ?? '0'));
    $tamanho_pizza = trim($_POST['tamanho'] ?? '');
    $categoria_pizza = trim($_POST['categoria'] ?? '');
    $estoque_minimo_pizza = trim($_POST['estoque_minimo'] ?? '0');

    $erros = array();
    if ($nome_pizza === '') { $erros[] = 'Informe o nome.'; }
    if ($ingredientes_pizza === '') { $erros[] = 'Informe os ingredientes.'; }
    if ($tamanho_pizza === '') { $erros[] = 'Informe o tamanho.'; }
    if ($categoria_pizza === '') { $erros[] = 'Informe a categoria.'; }
    if (!is_numeric($preco_pizza)) { $erros[] = 'Preço inválido.'; }
    if (!ctype_digit((string)$estoque_minimo_pizza)) { $erros[] = 'Estoque mínimo inválido.'; }

    // Normalizar tamanho
    $map_tamanho = array('Pequena'=>'Pequena','Media'=>'Media','Média'=>'Media','Grande'=>'Grande');
    if (isset($map_tamanho[$tamanho_pizza])) { $tamanho_pizza = $map_tamanho[$tamanho_pizza]; }
    if (!in_array($tamanho_pizza, array('Pequena','Media','Grande'), true)) { $erros[] = 'Tamanho inválido.'; }

    if (empty($erros)) {
        $preco = (float)$preco_pizza;
        $estoque_min = (int)$estoque_minimo_pizza;
        $stmt = $conn->prepare("UPDATE pizzas SET nome = ?, ingredientes = ?, preco = ?, tamanho = ?, categoria = ?, estoque_minimo = ? WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param('ssdssii', $nome_pizza, $ingredientes_pizza, $preco, $tamanho_pizza, $categoria_pizza, $estoque_min, $pizza_id);
            if ($stmt->execute()) {
                $_SESSION['flash_success'] = 'Pizza atualizada com sucesso.';
            } else {
                $_SESSION['flash_error'] = 'Erro ao atualizar pizza: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $_SESSION['flash_error'] = 'Erro ao preparar atualização: ' . $conn->error;
        }
        header("Location: pizzas.php");
        exit();
    } else {
        $_SESSION['flash_error'] = implode(' ', $erros);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pizza - Sistema Pizzaria</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Editar Pizza</h1>

        <form method="post">
            <div class="form-row">
                <div class="form-group">
                    <label>Nome:</label>
                    <input type="text" name="nome" required value="<?= htmlspecialchars($pizza['nome']) ?>">
                </div>
                <div class="form-group">
                    <label>Preço (R$):</label>
                    <input type="number" name="preco" step="0.01" required value="<?= $pizza['preco'] ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tamanho:</label>
                    <select name="tamanho" required>
                        <option value="Pequena" <?= $pizza['tamanho'] == 'Pequena' ? 'selected' : '' ?>>Pequena</option>
                        <option value="Media" <?= $pizza['tamanho'] == 'Media' ? 'selected' : '' ?>>Média</option>
                        <option value="Grande" <?= $pizza['tamanho'] == 'Grande' ? 'selected' : '' ?>>Grande</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Categoria:</label>
                    <input type="text" name="categoria" required value="<?= htmlspecialchars($pizza['categoria']) ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Estoque Mínimo:</label>
                    <input type="number" name="estoque_minimo" min="0" required value="<?= $pizza['estoque_minimo'] ?>">
                </div>
                <div class="form-group">
                    <label>Ingredientes:</label>
                    <textarea name="ingredientes" required><?= htmlspecialchars($pizza['ingredientes']) ?></textarea>
                </div>
            </div>
            <button type="submit" name="update" class="btn">Atualizar</button>
            <a href="pizzas.php" class="btn">Cancelar</a>
        </form>
    </div>
</body>
</html>
