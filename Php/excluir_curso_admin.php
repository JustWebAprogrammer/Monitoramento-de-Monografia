<?php
require_once 'config.php';
verificarAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$id_curso = (int)($_POST['id_curso'] ?? 0);

if (!$id_curso) {
    respostaJSON(false, 'ID do curso é obrigatório');
}

try {
    $pdo = conectarBD();

    // Verificar se curso existe
    $stmt = $pdo->prepare("SELECT nome_curso FROM curso WHERE id_curso = ?");
    $stmt->execute([$id_curso]);
    $curso = $stmt->fetch();
    
    if (!$curso) {
        respostaJSON(false, 'Curso não encontrado');
    }

    // Verificar se curso tem estudantes matriculados
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM estudante WHERE id_curso = ?");
    $stmt->execute([$id_curso]);
    $estudantes = $stmt->fetch();
    
    if ($estudantes['total'] > 0) {
        respostaJSON(false, 'Não é possível excluir este curso porque existem estudantes matriculados');
    }

    // Verificar se curso tem disciplinas
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM disciplina WHERE id_curso = ?");
    $stmt->execute([$id_curso]);
    $disciplinas = $stmt->fetch();
    
    if ($disciplinas['total'] > 0) {
        respostaJSON(false, 'Não é possível excluir este curso porque existem disciplinas associadas');
    }

    // Excluir curso
    $stmt = $pdo->prepare("DELETE FROM curso WHERE id_curso = ?");
    $stmt->execute([$id_curso]);

    respostaJSON(true, 'Curso excluído com sucesso!');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao excluir curso: ' . $e->getMessage());
}
?>