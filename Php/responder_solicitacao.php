<?php
require_once 'config.php';
verificarOrientador();

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    $id_solicitacao = $_POST['id_solicitacao'] ?? null;
    $estado = $_POST['estado'] ?? null;
    $resposta = trim($_POST['resposta'] ?? '');

    if (!$id_solicitacao || !$estado) {
        respostaJSON(false, 'ID da solicitação e estado são obrigatórios');
    }

    if (!in_array($estado, ['Aprovada', 'Recusada'])) {
        respostaJSON(false, 'Estado inválido');
    }

    // Verificar se a solicitação pertence ao orientador e está pendente
    $stmt = $pdo->prepare("
        SELECT id_solicitacao FROM solicitacao_orientacao
        WHERE id_solicitacao = ? AND id_orientador = ? AND estado = 'Pendente'
    ");
    $stmt->execute([$id_solicitacao, $id_orientador]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Solicitação não encontrada ou não autorizada');
    }

    // Atualizar solicitação
    $stmt = $pdo->prepare("
        UPDATE solicitacao_orientacao
        SET estado = ?, resposta_orientador = ?, data_resposta = NOW()
        WHERE id_solicitacao = ?
    ");
    $stmt->execute([$estado, $resposta, $id_solicitacao]);

    respostaJSON(true, 'Solicitação respondida com sucesso');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao responder solicitação: ' . $e->getMessage());
}
?>
