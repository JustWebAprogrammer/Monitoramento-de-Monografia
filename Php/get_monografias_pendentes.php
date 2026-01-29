<?php
require_once 'config.php';
verificarOrientador();

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Buscar monografias pendentes de avaliação
    $stmt = $pdo->prepare("
        SELECT
            m.id_monografia,
            m.titulo,
            m.descricao,
            m.data_envio,
            m.estado,
            m.caminho_arquivo,
            e.nome_completo as nome_estudante
        FROM monografia m
        JOIN estudante e ON m.id_estudante = e.id_estudante
        WHERE m.id_orientador = ? AND m.estado IN ('Submetida', 'Em Revisão')
        ORDER BY m.data_envio ASC
    ");
    $stmt->execute([$id_orientador]);
    $monografias = $stmt->fetchAll();

    respostaJSON(true, 'Monografias carregadas com sucesso', ['monografias' => $monografias]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar monografias: ' . $e->getMessage());
}
?>
