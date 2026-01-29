<?php
require_once 'config.php';
verificarAdmin();

try {
    $pdo = conectarBD();

    // Buscar todos os cursos com informações completas
    $stmt = $pdo->prepare("
        SELECT
            c.id_curso,
            c.nome_curso,
            c.duracao_anos,
            p.descricao as tipo_preco,
            p.valor as valor_preco,
            COUNT(DISTINCT d.id_disciplina) as total_disciplinas,
            COUNT(DISTINCT e.id_estudante) as total_estudantes
        FROM curso c
        LEFT JOIN precos p ON c.id_preco = p.id_preco
        LEFT JOIN disciplina d ON c.id_curso = d.id_curso
        LEFT JOIN estudante e ON c.id_curso = e.id_curso
        GROUP BY c.id_curso, c.nome_curso, c.duracao_anos, p.descricao, p.valor
        ORDER BY c.nome_curso
    ");
    $stmt->execute();
    $cursos = $stmt->fetchAll();

    respostaJSON(true, 'Cursos carregados com sucesso', ['cursos' => $cursos]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar cursos: ' . $e->getMessage());
}
?>
