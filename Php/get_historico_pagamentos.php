<?php
require_once 'config.php';
verificarRecepcionista();

try {
    $pdo = conectarBD();

    // Buscar histórico de pagamentos (últimos 100 registros)
    $stmt = $pdo->prepare("
        SELECT
            f.id_factura,
            f.numero_factura,
            f.descricao_servico,
            f.valor_original,
            f.desconto,
            f.valor_final,
            f.data_emissao,
            f.data_pagamento,
            f.data_confirmacao,
            f.estado,
            f.metodo_pagamento,
            f.referencia_pagamento,
            f.ano_lectivo,
            f.periodo,
            f.observacoes,
            e.id_estudante,
            e.nome_completo as nome_estudante,
            c.nome_curso,
            u.email,
            r.nome_completo as nome_recepcionista
        FROM factura f
        JOIN estudante e ON f.id_estudante = e.id_estudante
        JOIN usuario u ON e.id_usuario = u.id_usuario
        JOIN curso c ON e.id_curso = c.id_curso
        LEFT JOIN recepcionista r ON f.id_recepcionista = r.id_recepcionista
        WHERE f.estado IN ('Paga', 'Cancelada')
        ORDER BY f.data_pagamento DESC, f.data_confirmacao DESC
        LIMIT 100
    ");
    $stmt->execute();
    $pagamentos = $stmt->fetchAll();

    respostaJSON(true, 'Histórico de pagamentos carregado com sucesso', ['pagamentos' => $pagamentos]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar histórico de pagamentos: ' . $e->getMessage());
}
?>
