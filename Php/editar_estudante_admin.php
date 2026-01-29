<?php
require_once 'config.php';
verificarAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$id_estudante = (int)($_POST['id_estudante'] ?? 0);
$id_curso = (int)($_POST['id_curso'] ?? 0);
$ano_current = (int)($_POST['ano_current'] ?? 0);
$estado = sanitizar($_POST['estado'] ?? '');

if (!$id_estudante) {
    respostaJSON(false, 'ID do estudante é obrigatório');
}

if (!$id_curso || !$ano_current || empty($estado)) {
    respostaJSON(false, 'Todos os campos são obrigatórios');
}

if ($ano_current < 1 || $ano_current > 5) {
    respostaJSON(false, 'Ano atual deve ser entre 1 e 5');
}

if (!in_array($estado, ['Em Curso', 'Finalizado', 'Desistente'])) {
    respostaJSON(false, 'Estado inválido');
}

try {
    $pdo = conectarBD();

    // Verificar se estudante existe
    $stmt = $pdo->prepare("SELECT id_estudante FROM estudante WHERE id_estudante = ?");
    $stmt->execute([$id_estudante]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Estudante não encontrado');
    }

    // Verificar se curso existe
    $stmt = $pdo->prepare("SELECT id_curso FROM curso WHERE id_curso = ?");
    $stmt->execute([$id_curso]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Curso inválido');
    }

    // Atualizar estudante
    $stmt = $pdo->prepare("
        UPDATE estudante 
        SET id_curso = ?, ano_current = ?, estado = ?
        WHERE id_estudante = ?
    ");
    $stmt->execute([$id_curso, $ano_current, $estado, $id_estudante]);

    respostaJSON(true, 'Informações do estudante atualizadas com sucesso!');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao atualizar estudante: ' . $e->getMessage());
}
?>