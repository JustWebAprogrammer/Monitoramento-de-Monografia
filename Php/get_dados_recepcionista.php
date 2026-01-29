<?php
require_once 'config.php';
verificarRecepcionista();

try {
    $pdo = conectarBD();
    $id_recepcionista = $_SESSION['id_perfil'];

    // Buscar dados do recepcionista
    $stmt = $pdo->prepare("
        SELECT
            r.nome_completo,
            r.numero_telemovel,
            u.email
        FROM recepcionista r
        JOIN usuario u ON r.id_usuario = u.id_usuario
        WHERE r.id_recepcionista = ?
    ");
    $stmt->execute([$id_recepcionista]);
    $recepcionista = $stmt->fetch();

    if (!$recepcionista) {
        respostaJSON(false, 'Recepcionista não encontrado');
    }

    respostaJSON(true, 'Dados carregados com sucesso', ['recepcionista' => $recepcionista]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar dados: ' . $e->getMessage());
}
?>
