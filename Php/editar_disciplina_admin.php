<?php
require_once 'config.php';
verificarAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$id_disciplina = (int)($_POST['id_disciplina'] ?? 0);
$nome_disciplina = sanitizar($_POST['nome_disciplina'] ?? '');
$id_curso = (int)($_POST['id_curso'] ?? 0);
$ano = (int)($_POST['ano'] ?? 0);
$semestre = (int)($_POST['semestre'] ?? 0);

if (!$id_disciplina) {
    respostaJSON(false, 'ID da disciplina é obrigatório');
}

if (empty($nome_disciplina) || !$id_curso || !$ano || !$semestre) {
    respostaJSON(false, 'Todos os campos são obrigatórios');
}

if ($ano < 1 || $ano > 5) {
    respostaJSON(false, 'Ano deve ser entre 1 e 5');
}

if ($semestre < 1 || $semestre > 2) {
    respostaJSON(false, 'Semestre deve ser 1 ou 2');
}

try {
    $pdo = conectarBD();

    // Verificar se disciplina existe
    $stmt = $pdo->prepare("SELECT id_disciplina, id_curso FROM disciplina WHERE id_disciplina = ?");
    $stmt->execute([$id_disciplina]);
    $disciplina_existente = $stmt->fetch();
    
    if (!$disciplina_existente) {
        respostaJSON(false, 'Disciplina não encontrada');
    }

    // Verificar se curso existe
    $stmt = $pdo->prepare("SELECT id_curso FROM curso WHERE id_curso = ?");
    $stmt->execute([$id_curso]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Curso inválido');
    }

    // Verificar se novo nome já existe (exceto para esta disciplina)
    $stmt = $pdo->prepare("
        SELECT id_disciplina 
        FROM disciplina 
        WHERE nome_disciplina = ? 
        AND id_curso = ? 
        AND id_disciplina != ?
    ");
    $stmt->execute([$nome_disciplina, $id_curso, $id_disciplina]);
    if ($stmt->fetch()) {
        respostaJSON(false, 'Já existe uma disciplina com este nome neste curso');
    }

    // Atualizar disciplina
    $stmt = $pdo->prepare("
        UPDATE disciplina 
        SET nome_disciplina = ?, id_curso = ?, ano = ?, semestre = ?
        WHERE id_disciplina = ?
    ");
    $stmt->execute([$nome_disciplina, $id_curso, $ano, $semestre, $id_disciplina]);

    respostaJSON(true, 'Disciplina atualizada com sucesso!');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao atualizar disciplina: ' . $e->getMessage());
}
?>