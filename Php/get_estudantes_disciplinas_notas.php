<?php
require_once 'config.php';
verificarAdmin();

header('Content-Type: application/json');

try {
    $pdo = conectarBD();

    // Obter todas as disciplinas com seus responsáveis
    $sql_disciplinas = "
        SELECT 
            d.id_disciplina,
            d.nome_disciplina,
            d.ano,
            d.semestre,
            c.nome_curso,
            o.id_orientador,
            o.nome_Completo as nome_orientador
        FROM disciplina d
        INNER JOIN curso c ON d.id_curso = c.id_curso
        LEFT JOIN orientador o ON d.id_orientador = o.id_orientador
        ORDER BY c.nome_curso, d.ano, d.semestre, d.nome_disciplina
    ";
    
    $stmt_disciplinas = $pdo->prepare($sql_disciplinas);
    $stmt_disciplinas->execute();
    $disciplinas = $stmt_disciplinas->fetchAll(PDO::FETCH_ASSOC);

    // Obter todos os estudantes
    $sql_estudantes = "
        SELECT 
            e.id_estudante,
            e.nome_completo,
            e.numero_telemovel,
            c.nome_curso,
            e.ano_current
        FROM estudante e
        INNER JOIN curso c ON e.id_curso = c.id_curso
        ORDER BY c.nome_curso, e.nome_completo
    ";
    
    $stmt_estudantes = $pdo->prepare($sql_estudantes);
    $stmt_estudantes->execute();
    $estudantes = $stmt_estudantes->fetchAll(PDO::FETCH_ASSOC);

    // Obter notas existentes
    $sql_notas = "
        SELECT 
            n.id_estudante,
            n.id_disciplina,
            n.nota1,
            n.nota2,
            n.nota3,
            n.data_atribuicao,
            ROUND((COALESCE(n.nota1, 0) + COALESCE(n.nota2, 0) + COALESCE(n.nota3, 0)) / 
                  (CASE WHEN n.nota1 IS NOT NULL THEN 1 ELSE 0 END + 
                   CASE WHEN n.nota2 IS NOT NULL THEN 1 ELSE 0 END + 
                   CASE WHEN n.nota3 IS NOT NULL THEN 1 ELSE 0 END), 2) as nota_final
        FROM nota n
    ";
    
    $stmt_notas = $pdo->prepare($sql_notas);
    $stmt_notas->execute();
    $notas = $stmt_notas->fetchAll(PDO::FETCH_ASSOC);

    // Organizar notas por estudante/disciplina para fácil acesso
    $notas_por_estudante_disciplina = [];
    foreach ($notas as $nota) {
        $key = $nota['id_estudante'] . '_' . $nota['id_disciplina'];
        $notas_por_estudante_disciplina[$key] = $nota;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Dados carregados com sucesso',
        'data' => [
            'disciplinas' => $disciplinas,
            'estudantes' => $estudantes,
            'notas_por_estudante_disciplina' => $notas_por_estudante_disciplina
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar dados: ' . $e->getMessage()
    ]);
}
?>