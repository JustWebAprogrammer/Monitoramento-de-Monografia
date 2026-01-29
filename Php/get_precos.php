<?php
require_once 'config.php';

try {
    $pdo = conectarBD();

    // Buscar todos os preços disponíveis
    $stmt = $pdo->prepare("SELECT id_preco, descricao, valor FROM precos ORDER BY descricao");
    $stmt->execute();
    $precos = $stmt->fetchAll();

    respostaJSON(true, 'Preços carregados com sucesso', ['precos' => $precos]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar preços: ' . $e->getMessage());
}
?>
