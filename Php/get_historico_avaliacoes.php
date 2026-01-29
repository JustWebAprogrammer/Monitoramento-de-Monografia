<?php
require_once 'config.php';
verificarOrientador();

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Buscar histórico de avaliações de pré-monografias
    $stmt = $pdo->prepare("
        SELECT
            'Pré-monografia' as tipo,
            p.titulo,
            p.estado,
            NULL as nota,
            p.data_visualizacao as data_avaliacao,
            e.nome_completo as nome_estudante
        FROM premonografia p
        JOIN estudante e ON p.id_estudante = e.id_estudante
        WHERE p.id_orientador = ? AND p.estado IN ('Aprovada', 'Rejeitada')
        UNION ALL
        SELECT
            'Monografia' as tipo,
            m.titulo,
            m.estado,
            m.nota,
            m.data_visualizacao as data_avaliacao,
            e.nome_completo as nome_estudante
        FROM monografia m
        JOIN estudante e ON m.id_estudante = e.id_estudante
        WHERE m.id_orientador = ? AND m.estado IN ('Aprovada', 'Rejeitada', 'Defendida')
        ORDER BY data_avaliacao DESC
        LIMIT 20
    ");
    $stmt->execute([$id_orientador, $id_orientador]);
    $avaliacoes = $stmt->fetchAll();

    respostaJSON(true, 'Histórico carregado com sucesso', ['avaliacoes' => $avaliacoes]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar histórico: ' . $e->getMessage());
}
?>
