<?php
require_once 'config.php';
verificarOrientador();

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Buscar departamento do orientador
    $stmt = $pdo->prepare("SELECT id_departamento FROM orientador WHERE id_orientador = ?");
    $stmt->execute([$id_orientador]);
    $orientador = $stmt->fetch();

    if (!$orientador) {
        respostaJSON(false, 'Orientador não encontrado');
    }

    $id_departamento = $orientador['id_departamento'];

    // Buscar disciplinas de cursos do mesmo departamento
    $stmt = $pdo->prepare("
        SELECT DISTINCT
            d.id_disciplina,
            d.nome_disciplina,
            d.ano,
            d.semestre,
            c.nome_curso,
            c.id_curso
        FROM disciplina d
        JOIN curso c ON d.id_curso = c.id_curso
        WHERE c.id_departamento = ?
        ORDER BY c.nome_curso, d.ano, d.semestre, d.nome_disciplina
    ");
    $stmt->execute([$id_departamento]);
    $disciplinas = $stmt->fetchAll();

    respostaJSON(true, 'Disciplinas carregadas com sucesso', ['disciplinas' => $disciplinas]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar disciplinas: ' . $e->getMessage());
}
?>
