<?php
require_once 'config.php';
verificarRecepcionista();

try {
    $pdo = conectarBD();

    // Buscar pagamentos pendentes (facturas não pagas ou aguardando confirmação)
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
            f.comprovativo_arquivo,
            e.id_estudante,
            e.nome_completo as nome_estudante,
            c.nome_curso,
            u.email
        FROM factura f
        JOIN estudante e ON f.id_estudante = e.id_estudante
        JOIN usuario u ON e.id_usuario = u.id_usuario
        JOIN curso c ON e.id_curso = c.id_curso
        WHERE f.estado IN ('Pendente', 'Vencida')
        ORDER BY f.data_vencimento ASC, f.data_emissao DESC
    ");
    $stmt->execute();
    $pagamentos = $stmt->fetchAll();

    respostaJSON(true, 'Pagamentos pendentes carregados com sucesso', ['pagamentos' => $pagamentos]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar pagamentos pendentes: ' . $e->getMessage());
}
?>
