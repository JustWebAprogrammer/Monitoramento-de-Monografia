<?php
require_once 'config.php';
verificarOrientador();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$id_monografia = (int)($_POST['id_monografia'] ?? 0);
$estado = sanitizar($_POST['estado'] ?? '');
$nota = isset($_POST['nota']) ? (float)$_POST['nota'] : null;
$feedback = sanitizar($_POST['feedback'] ?? '');

if (!$id_monografia || empty($estado) || empty($feedback)) {
    respostaJSON(false, 'Todos os campos são obrigatórios');
}

if (!in_array($estado, ['Em Revisão', 'Aprovada', 'Rejeitada', 'Defendida'])) {
    respostaJSON(false, 'Estado inválido');
}

if (in_array($estado, ['Aprovada', 'Defendida']) && ($nota < 0 || $nota > 20)) {
    respostaJSON(false, 'Nota deve estar entre 0 e 20');
}

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Verificar se a monografia pertence a este orientador
    $stmt = $pdo->prepare("SELECT id_monografia FROM monografia WHERE id_monografia = ? AND id_orientador = ?");
    $stmt->execute([$id_monografia, $id_orientador]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Monografia não encontrada ou não autorizada');
    }

    // Atualizar monografia
    $stmt = $pdo->prepare("
        UPDATE monografia
        SET estado = ?, nota = ?, feedback = ?, data_visualizacao = NOW()
        WHERE id_monografia = ?
    ");
    $stmt->execute([$estado, $nota, $feedback, $id_monografia]);

    respostaJSON(true, 'Monografia avaliada com sucesso');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao avaliar monografia: ' . $e->getMessage());
}
?>
