<?php
require_once 'config.php';
verificarAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$nome_disciplina = sanitizar($_POST['nome_disciplina'] ?? '');
$id_curso = (int)($_POST['id_curso'] ?? 0);
$ano = (int)($_POST['ano'] ?? 0);
$semestre = (int)($_POST['semestre'] ?? 0);
$id_orientador = (int)($_POST['id_orientador'] ?? 0);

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

    // Verificar se curso existe
    $stmt = $pdo->prepare("SELECT id_curso FROM curso WHERE id_curso = ?");
    $stmt->execute([$id_curso]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Curso inválido');
    }

    // Verificar se disciplina já existe neste curso
    $stmt = $pdo->prepare("SELECT id_disciplina FROM disciplina WHERE nome_disciplina = ? AND id_curso = ?");
    $stmt->execute([$nome_disciplina, $id_curso]);
    if ($stmt->fetch()) {
        respostaJSON(false, 'Já existe uma disciplina com este nome neste curso');
    }

    // Verificar se orientador existe (se fornecido)
    if ($id_orientador > 0) {
        $stmt = $pdo->prepare("SELECT id_orientador FROM orientador WHERE id_orientador = ?");
        $stmt->execute([$id_orientador]);
        if (!$stmt->fetch()) {
            respostaJSON(false, 'Orientador inválido');
        }
    }

    // Inserir disciplina
    $stmt = $pdo->prepare("
        INSERT INTO disciplina (nome_disciplina, id_curso, ano, semestre, id_orientador)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$nome_disciplina, $id_curso, $ano, $semestre, $id_orientador > 0 ? $id_orientador : null]);

    respostaJSON(true, 'Disciplina cadastrada com sucesso!');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao cadastrar disciplina: ' . $e->getMessage());
}
?>