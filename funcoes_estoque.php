<?php
// Função para pegar pizzas com estoque baixo
function getPizzasEstoqueBaixo($conn) {
    // Buscar todas as pizzas
    $sql = "SELECT * FROM pizzas WHERE ativo = 1";
    $resultado = $conn->query($sql);
    
    $pizzas_estoque_baixo = array();
    
    // Para cada pizza, calcular o estoque
    while ($pizza = $resultado->fetch_assoc()) {
        $pizza_id = $pizza['id'];
        
        // Somar todas as entradas
        $sql_entradas = "SELECT SUM(quantidade) as total FROM movimentacoes WHERE pizza_id = $pizza_id AND tipo = 'entrada'";
        $entradas = $conn->query($sql_entradas)->fetch_assoc();
        $total_entradas = $entradas['total'] ? $entradas['total'] : 0;
        
        // Somar todas as saídas
        $sql_saidas = "SELECT SUM(quantidade) as total FROM movimentacoes WHERE pizza_id = $pizza_id AND tipo = 'saida'";
        $saidas = $conn->query($sql_saidas)->fetch_assoc();
        $total_saidas = $saidas['total'] ? $saidas['total'] : 0;
        
        // Calcular estoque atual
        $estoque_atual = $total_entradas - $total_saidas;
        
        // Se estoque está baixo, adicionar na lista
        if ($estoque_atual <= $pizza['estoque_minimo']) {
            $pizza['estoque_atual'] = $estoque_atual;
            $pizzas_estoque_baixo[] = $pizza;
        }
    }
    
    return $pizzas_estoque_baixo;
}

// Função para gerar alerta de estoque baixo
function gerarAlertaEstoque($conn) {
    $pizzas_com_estoque_baixo = getPizzasEstoqueBaixo($conn);
    
    // Se não tem pizzas com estoque baixo
    if (empty($pizzas_com_estoque_baixo)) {
        return null;
    }
    
    // Se tem pizzas com estoque baixo, criar o alerta
    $quantidade_pizzas = count($pizzas_com_estoque_baixo);
    
    return array(
        'quantidade' => $quantidade_pizzas,
        'pizzas' => $pizzas_com_estoque_baixo,
        'mensagem' => $quantidade_pizzas . " pizza(s) com estoque baixo!"
    );
}
?>
