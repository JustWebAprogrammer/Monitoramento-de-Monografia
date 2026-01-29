<?php
require_once 'config.php';
verificarEstudante();

try {
    $pdo = conectarBD();
    $id_estudante = $_SESSION['id_perfil'];

    // Buscar pré-monografia mais recente
    $stmt = $pdo->prepare("
        SELECT estado, data_envio, feedback
        FROM premonografia
        WHERE id_estudante = ?
        ORDER BY data_envio DESC
        LIMIT 1
    ");
    $stmt->execute([$id_estudante]);
    $premonografia = $stmt->fetch();

    // Buscar monografia mais recente
    $stmt = $pdo->prepare("
        SELECT estado, data_envio, feedback, nota
        FROM monografia
        WHERE id_estudante = ?
        ORDER BY data_envio DESC
        LIMIT 1
    ");
    $stmt->execute([$id_estudante]);
    $monografia = $stmt->fetch();

    respostaJSON(true, 'Status carregado com sucesso', [
        'premonografia' => $premonografia ?: null,
        'monografia' => $monografia ?: null
    ]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar status: ' . $e->getMessage());
}
?>
