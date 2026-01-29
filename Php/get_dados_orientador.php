<?php
require_once 'config.php';
verificarOrientador();

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Buscar dados do orientador
    $stmt = $pdo->prepare("
        SELECT
            o.nome_completo,
            o.numero_telemovel,
            d.nome_departamento as departamento,
            u.email
        FROM orientador o
        JOIN usuario u ON o.id_usuario = u.id_usuario
        JOIN departamento d ON o.id_departamento = d.id_departamento
        WHERE o.id_orientador = ?
    ");
    $stmt->execute([$id_orientador]);
    $orientador = $stmt->fetch();

    if (!$orientador) {
        respostaJSON(false, 'Orientador não encontrado');
    }

    respostaJSON(true, 'Dados carregados com sucesso', ['orientador' => $orientador]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar dados: ' . $e->getMessage());
}
?>
