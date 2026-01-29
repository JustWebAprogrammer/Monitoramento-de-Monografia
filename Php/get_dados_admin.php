<?php
require_once 'config.php';
verificarAdmin();

try {
    $pdo = conectarBD();
    $id_admin = $_SESSION['id_perfil'];

    // Buscar dados do administrador
    $stmt = $pdo->prepare("
        SELECT
            a.nome_completo,
            a.numero_telemovel,
            u.email
        FROM admin a
        JOIN usuario u ON a.id_usuario = u.id_usuario
        WHERE a.id_admin = ?
    ");
    $stmt->execute([$id_admin]);
    $admin = $stmt->fetch();

    if (!$admin) {
        respostaJSON(false, 'Administrador não encontrado');
    }

    respostaJSON(true, 'Dados carregados com sucesso', ['admin' => $admin]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar dados: ' . $e->getMessage());
}
?>
