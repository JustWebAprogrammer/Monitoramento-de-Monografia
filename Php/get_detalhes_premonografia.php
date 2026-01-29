<?php
require_once 'config.php';
verificarOrientador();

$id_pre_monografia = (int)($_GET['id'] ?? 0);

if (!$id_pre_monografia) {
    respostaJSON(false, 'ID da pré-monografia é obrigatório');
}

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Buscar detalhes da pré-monografia
    $stmt = $pdo->prepare("
        SELECT
            p.*,
            e.nome_completo as nome_estudante
        FROM premonografia p
        JOIN estudante e ON p.id_estudante = e.id_estudante
        WHERE p.id_pre_monografia = ? AND p.id_orientador = ?
    ");
    $stmt->execute([$id_pre_monografia, $id_orientador]);
    $premonografia = $stmt->fetch();

    if (!$premonografia) {
        respostaJSON(false, 'Pré-monografia não encontrada ou não autorizada');
    }

    respostaJSON(true, 'Detalhes carregados com sucesso', $premonografia);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar detalhes: ' . $e->getMessage());
}
?>
