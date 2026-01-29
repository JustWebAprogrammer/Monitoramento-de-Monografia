<?php
require_once 'config.php';
verificarAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$id_disciplina = (int)($_POST['id_disciplina'] ?? 0);

if (!$id_disciplina) {
    respostaJSON(false, 'ID da disciplina é obrigatório');
}

try {
    $pdo = conectarBD();

    // Verificar se disciplina existe
    $stmt = $pdo->prepare("SELECT nome_disciplina FROM disciplina WHERE id_disciplina = ?");
    $stmt->execute([$id_disciplina]);
    $disciplina = $stmt->fetch();
    
    if (!$disciplina) {
        respostaJSON(false, 'Disciplina não encontrada');
    }

    // Verificar se disciplina tem matrículas no currículo acadêmico
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM curriculo_academico WHERE id_disciplina = ?");
    $stmt->execute([$id_disciplina]);
    $matriculas = $stmt->fetch();
    
    if ($matriculas['total'] > 0) {
        respostaJSON(false, 'Não é possível excluir esta disciplina porque existem estudantes matriculados');
    }

    // Excluir disciplina
    $stmt = $pdo->prepare("DELETE FROM disciplina WHERE id_disciplina = ?");
    $stmt->execute([$id_disciplina]);

    respostaJSON(true, 'Disciplina excluída com sucesso!');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao excluir disciplina: ' . $e->getMessage());
}
?>