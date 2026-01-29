<?php
require_once 'config.php';
verificarRecepcionista();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$id_factura = (int)($_POST['id_factura'] ?? 0);
$metodo_pagamento = sanitizar($_POST['metodo_pagamento'] ?? '');
$referencia_pagamento = sanitizar($_POST['referencia_pagamento'] ?? '');
$observacoes = sanitizar($_POST['observacoes'] ?? '');

if (!$id_factura) {
    respostaJSON(false, 'ID da factura não fornecido');
}

try {
    $pdo = conectarBD();
    $id_recepcionista = $_SESSION['id_perfil'];

    // Verificar se a factura existe e está pendente
    $stmt = $pdo->prepare("
        SELECT id_factura, estado FROM factura WHERE id_factura = ?
    ");
    $stmt->execute([$id_factura]);
    $factura = $stmt->fetch();

    if (!$factura) {
        respostaJSON(false, 'Factura não encontrada');
    }

    if ($factura['estado'] !== 'Pendente') {
        respostaJSON(false, 'Esta factura não está pendente de confirmação');
    }

    // Confirmar o pagamento
    $stmt = $pdo->prepare("
        UPDATE factura
        SET estado = 'Paga',
            data_pagamento = NOW(),
            metodo_pagamento = ?,
            referencia_pagamento = ?,
            observacoes = CONCAT(IFNULL(observacoes, ''), ?),
            id_recepcionista = ?,
            data_confirmacao = NOW()
        WHERE id_factura = ?
    ");
    $stmt->execute([
        $metodo_pagamento,
        $referencia_pagamento,
        $observacoes ? "\nConfirmado por recepcionista: $observacoes" : '',
        $id_recepcionista,
        $id_factura
    ]);

    respostaJSON(true, 'Pagamento confirmado com sucesso');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao confirmar pagamento: ' . $e->getMessage());
}
?>
