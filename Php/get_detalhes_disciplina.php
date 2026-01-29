<?php
require_once 'config.php';
verificarAdmin();

if (!isset($_GET['id_disciplina'])) {
    respostaJSON(false, 'ID da disciplina não fornecido');
}

$id_disciplina = (int)$_GET['id_disciplina'];

try {
    $pdo = conectarBD();

    // Buscar informações da disciplina
    $stmt = $pdo->prepare("
        SELECT 
            d.id_disciplina,
            d.nome_disciplina,
            d.id_curso,
            d.ano,
            d.semestre,
            c.nome_curso
        FROM disciplina d
        LEFT JOIN curso c ON d.id_curso = c.id_curso
        WHERE d.id_disciplina = ?
    ");
    $stmt->execute([$id_disciplina]);
    $disciplina = $stmt->fetch();

    if (!$disciplina) {
        respostaJSON(false, 'Disciplina não encontrada');
    }

    respostaJSON(true, 'Dados da disciplina carregados com sucesso', ['disciplina' => $disciplina]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar dados da disciplina: ' . $e->getMessage());
}
?>