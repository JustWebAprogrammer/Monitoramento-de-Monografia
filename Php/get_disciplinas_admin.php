<?php
require_once 'config.php';
verificarAdmin();

try {
    $pdo = conectarBD();

    // Buscar todas as disciplinas com informações completas
    $stmt = $pdo->prepare("
        SELECT
            d.id_disciplina,
            d.nome_disciplina,
            d.ano,
            d.semestre,
            c.nome_curso,
            c.id_curso,
            COUNT(DISTINCT ca.id_curriculo) as total_matriculas
        FROM disciplina d
        JOIN curso c ON d.id_curso = c.id_curso
        LEFT JOIN curriculo_academico ca ON d.id_disciplina = ca.id_disciplina
        GROUP BY d.id_disciplina, d.nome_disciplina, d.ano, d.semestre, c.nome_curso, c.id_curso
        ORDER BY c.nome_curso, d.ano, d.semestre, d.nome_disciplina
    ");
    $stmt->execute();
    $disciplinas = $stmt->fetchAll();

    respostaJSON(true, 'Disciplinas carregadas com sucesso', ['disciplinas' => $disciplinas]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar disciplinas: ' . $e->getMessage());
}
?>
