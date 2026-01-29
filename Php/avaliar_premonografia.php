<?php
require_once 'config.php';
verificarOrientador();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$id_pre_monografia = (int)($_POST['id_pre_monografia'] ?? 0);
$estado = sanitizar($_POST['estado'] ?? '');
$feedback = sanitizar($_POST['feedback'] ?? '');

if (!$id_pre_monografia || empty($estado) || empty($feedback)) {
    respostaJSON(false, 'Todos os campos são obrigatórios');
}

if (!in_array($estado, ['Em Revisão', 'Aprovada', 'Rejeitada'])) {
    respostaJSON(false, 'Estado inválido');
}

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Verificar se a pré-monografia pertence a este orientador
    $stmt = $pdo->prepare("SELECT id_pre_monografia FROM premonografia WHERE id_pre_monografia = ? AND id_orientador = ?");
    $stmt->execute([$id_pre_monografia, $id_orientador]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Pré-monografia não encontrada ou não autorizada');
    }

    // Atualizar pré-monografia
    $stmt = $pdo->prepare("
        UPDATE premonografia
        SET estado = ?, feedback = ?, data_visualizacao = NOW()
        WHERE id_pre_monografia = ?
    ");
    $stmt->execute([$estado, $feedback, $id_pre_monografia]);

    respostaJSON(true, 'Pré-monografia avaliada com sucesso');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao avaliar pré-monografia: ' . $e->getMessage());
}
?>
