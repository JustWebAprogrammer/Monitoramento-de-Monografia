<?php
require_once 'config.php';
verificarEstudante();

try {
    $pdo = conectarBD();
    $id_estudante = $_SESSION['id_perfil'];

    // Buscar pré-projetos do estudante
    $stmt = $pdo->prepare("
        SELECT
            pm.id_pre_monografia,
            pm.titulo,
            pm.descricao,
            pm.data_envio,
            pm.estado,
            pm.feedback,
            pm.caminho_arquivo,
            o.nome_completo as nome_orientador
        FROM premonografia pm
        JOIN orientador o ON pm.id_orientador = o.id_orientador
        WHERE pm.id_estudante = ?
        ORDER BY pm.data_envio DESC
    ");
    $stmt->execute([$id_estudante]);
    $preprojetos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    respostaJSON(true, 'Pré-projetos carregados com sucesso', ['preprojetos' => $preprojetos]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar pré-projetos: ' . $e->getMessage());
}
?>
