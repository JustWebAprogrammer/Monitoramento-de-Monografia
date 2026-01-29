<?php
require_once 'config.php';
verificarOrientador();

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Buscar pré-monografias pendentes de avaliação
    $stmt = $pdo->prepare("
        SELECT
            p.id_pre_monografia,
            p.titulo,
            p.descricao,
            p.data_envio,
            p.estado,
            p.caminho_arquivo,
            e.nome_completo as nome_estudante
        FROM premonografia p
        JOIN estudante e ON p.id_estudante = e.id_estudante
        WHERE p.id_orientador = ? AND p.estado = 'Submetida'
        ORDER BY p.data_envio ASC
    ");
    $stmt->execute([$id_orientador]);
    $premonografias = $stmt->fetchAll();

    respostaJSON(true, 'Pré-monografias carregadas com sucesso', ['premonografias' => $premonografias]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar pré-monografias: ' . $e->getMessage());
}
?>
