<?php
require_once 'config.php';
verificarEstudante();

try {
    $pdo = conectarBD();
    $id_estudante = $_SESSION['id_perfil'];

    $id_orientador = $_POST['id_orientador'] ?? null;
    $mensagem = trim($_POST['mensagem'] ?? '');

    if (!$id_orientador || !$mensagem) {
        respostaJSON(false, 'Todos os campos são obrigatórios');
    }

    // Verificar se o orientador existe
    $stmt = $pdo->prepare("SELECT id_orientador FROM orientador WHERE id_orientador = ?");
    $stmt->execute([$id_orientador]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Orientador não encontrado');
    }

    // Inserir solicitação
    $stmt = $pdo->prepare("
        INSERT INTO solicitacao_orientacao (id_estudante, id_orientador, mensagem)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$id_estudante, $id_orientador, $mensagem]);

    respostaJSON(true, 'Solicitação enviada com sucesso');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao enviar solicitação: ' . $e->getMessage());
}
?>
