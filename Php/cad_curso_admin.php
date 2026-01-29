<?php
require_once 'config.php';
verificarAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$nome_curso = sanitizar($_POST['nome_curso'] ?? '');
$duracao_anos = (int)($_POST['duracao_anos'] ?? 0);
$id_preco = (int)($_POST['id_preco'] ?? 0);
$id_departamento = (int)($_POST['id_departamento'] ?? 0);

if (empty($nome_curso) || !$duracao_anos || !$id_preco || !$id_departamento) {
    respostaJSON(false, 'Todos os campos são obrigatórios');
}

if ($duracao_anos < 1 || $duracao_anos > 6) {
    respostaJSON(false, 'Duração do curso deve ser entre 1 e 6 anos');
}

try {
    $pdo = conectarBD();

    // Verificar se curso já existe
    $stmt = $pdo->prepare("SELECT id_curso FROM curso WHERE nome_curso = ?");
    $stmt->execute([$nome_curso]);
    if ($stmt->fetch()) {
        respostaJSON(false, 'Já existe um curso com este nome');
    }

    // Verificar se preço existe
    $stmt = $pdo->prepare("SELECT id_preco FROM precos WHERE id_preco = ?");
    $stmt->execute([$id_preco]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Preço inválido');
    }

    // Verificar se departamento existe
    $stmt = $pdo->prepare("SELECT id_departamento FROM departamento WHERE id_departamento = ?");
    $stmt->execute([$id_departamento]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Departamento inválido');
    }

    // Inserir curso
    $stmt = $pdo->prepare("
        INSERT INTO curso (nome_curso, duracao_anos, id_preco, id_departamento)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$nome_curso, $duracao_anos, $id_preco, $id_departamento]);

    respostaJSON(true, 'Curso cadastrado com sucesso!');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao cadastrar curso: ' . $e->getMessage());
}
?>