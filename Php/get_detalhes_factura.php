<?php
require_once 'config.php';
verificarRecepcionista();

$id_factura = (int)($_GET['id'] ?? 0);

if (!$id_factura) {
    respostaJSON(false, 'ID da factura não fornecido');
}

try {
    $pdo = conectarBD();

    // Buscar detalhes da factura
    $stmt = $pdo->prepare("
        SELECT
            f.id_factura,
            f.numero_factura,
            f.descricao_servico,
            f.valor_original,
            f.desconto,
            f.valor_final,
            f.data_emissao,
            f.data_vencimento,
            f.estado,
            f.metodo_pagamento,
            f.referencia_pagamento,
            f.ano_lectivo,
            f.periodo,
            f.observacoes,
            e.id_estudante,
            e.nome_completo as nome_estudante,
            c.nome_curso,
            u.email
        FROM factura f
        JOIN estudante e ON f.id_estudante = e.id_estudante
        JOIN usuario u ON e.id_usuario = u.id_usuario
        JOIN curso c ON e.id_curso = c.id_curso
        WHERE f.id_factura = ?
    ");
    $stmt->execute([$id_factura]);
    $factura = $stmt->fetch();

    if (!$factura) {
        respostaJSON(false, 'Factura não encontrada');
    }

    respostaJSON(true, 'Detalhes da factura carregados com sucesso', $factura);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar detalhes da factura: ' . $e->getMessage());
}
?>
