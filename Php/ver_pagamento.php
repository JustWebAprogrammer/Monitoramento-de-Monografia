<?php
require_once 'config.php';
verificarEstudante();

try {
    $pdo = conectarBD();
    $id_estudante = $_SESSION['id_perfil'];

    // Buscar informações de pagamento da monografia
    // Como não há tabela específica de preços para monografia no banco atual,
    // vamos buscar na tabela Factura onde está relacionada com monografia
    $stmt = $pdo->prepare("
        SELECT
            f.estado,
            f.data_pagamento,
            f.valor_final,
            f.descricao_servico,
            f.metodo_pagamento,
            f.referencia_pagamento,
            f.data_vencimento
        FROM factura f
        WHERE f.id_estudante = ?
        AND f.descricao_servico LIKE '%monografia%'
        ORDER BY f.data_emissao DESC
        LIMIT 1
    ");
    $stmt->execute([$id_estudante]);
    $pagamento = $stmt->fetch();

    // Se não encontrar pagamento específico para monografia,
    // buscar preço da monografia na tabela Precos
    if (!$pagamento) {
        $stmt = $pdo->prepare("
            SELECT p.descricao, p.valor
            FROM precos p
            WHERE p.descricao LIKE '%monografia%'
            LIMIT 1
        ");
        $stmt->execute();
        $preco = $stmt->fetch();

        if ($preco) {
            $pagamento = [
                'estado' => 'Pendente',
                'valor_final' => $preco['valor'],
                'descricao_servico' => $preco['descricao'],
                'data_pagamento' => null,
                'metodo_pagamento' => null,
                'referencia_pagamento' => null,
                'data_vencimento' => null
            ];
        } else {
            // Valor padrão se não encontrar preço
            $pagamento = [
                'estado' => 'Não definido',
                'valor_final' => 0.00,
                'descricao_servico' => 'Taxa de Monografia',
                'data_pagamento' => null,
                'metodo_pagamento' => null,
                'referencia_pagamento' => null,
                'data_vencimento' => null
            ];
        }
    }

    respostaJSON(true, 'Informações de pagamento carregadas', ['pagamento' => $pagamento]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar informações de pagamento: ' . $e->getMessage());
}
?>
