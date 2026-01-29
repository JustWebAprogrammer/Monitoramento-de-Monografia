<?php
require_once 'config.php';
verificarOrientador();

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Buscar estudantes orientados (através de pré-monografias e monografias)
    $stmt = $pdo->prepare("
        SELECT DISTINCT
            e.id_estudante,
            e.nome_completo,
            e.numero_telemovel,
            e.ano_current,
            c.nome_curso,
            u.email,
            COUNT(DISTINCT pm.id_pre_monografia) as total_premonografias,
            COUNT(DISTINCT m.id_monografia) as total_monografias
        FROM estudante e
        JOIN usuario u ON e.id_usuario = u.id_usuario
        JOIN curso c ON e.id_curso = c.id_curso
        LEFT JOIN premonografia pm ON e.id_estudante = pm.id_estudante AND pm.id_orientador = ?
        LEFT JOIN monografia m ON e.id_estudante = m.id_estudante AND m.id_orientador = ?
        WHERE (pm.id_orientador = ? OR m.id_orientador = ?)
        GROUP BY e.id_estudante, e.nome_completo, e.numero_telemovel, e.ano_current, c.nome_curso, u.email
        ORDER BY e.nome_completo
    ");
    $stmt->execute([$id_orientador, $id_orientador, $id_orientador, $id_orientador]);
    $estudantes = $stmt->fetchAll();

    respostaJSON(true, 'Estudantes carregados com sucesso', ['estudantes' => $estudantes]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar estudantes: ' . $e->getMessage());
}
?>
