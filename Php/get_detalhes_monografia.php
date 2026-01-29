<?php
require_once 'config.php';
verificarOrientador();

$id_monografia = (int)($_GET['id'] ?? 0);

if (!$id_monografia) {
    respostaJSON(false, 'ID da monografia não fornecido');
}

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Buscar detalhes da monografia
    $stmt = $pdo->prepare("
        SELECT
            m.id_monografia,
            m.titulo,
            m.descricao,
            m.data_envio,
            m.estado,
            m.caminho_arquivo,
            m.nota,
            m.feedback,
            e.nome_completo as nome_estudante,
            e.id_estudante
        FROM monografia m
        JOIN estudante e ON m.id_estudante = e.id_estudante
        WHERE m.id_monografia = ? AND m.id_orientador = ?
    ");
    $stmt->execute([$id_monografia, $id_orientador]);
    $monografia = $stmt->fetch();

    if (!$monografia) {
        respostaJSON(false, 'Monografia não encontrada ou não autorizada');
    }

    respostaJSON(true, 'Detalhes carregados com sucesso', $monografia);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar detalhes: ' . $e->getMessage());
}
?>
