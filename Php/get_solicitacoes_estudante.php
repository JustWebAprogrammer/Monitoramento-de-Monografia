<?php
require_once 'config.php';
verificarEstudante();

try {
    $pdo = conectarBD();
    $id_estudante = $_SESSION['id_perfil'];

    // Buscar solicitações do estudante
    $stmt = $pdo->prepare("
        SELECT
            s.id_solicitacao,
            s.mensagem,
            s.data_solicitacao,
            s.estado,
            s.data_resposta,
            s.resposta_orientador,
            o.nome_completo as nome_orientador,
            d.nome_departamento as departamento
        FROM solicitacao_orientacao s
        JOIN orientador o ON s.id_orientador = o.id_orientador
        JOIN departamento d ON o.id_departamento = d.id_departamento
        WHERE s.id_estudante = ?
        ORDER BY s.data_solicitacao DESC
    ");
    $stmt->execute([$id_estudante]);
    $solicitacoes = $stmt->fetchAll();

    respostaJSON(true, 'Solicitações carregadas com sucesso', ['solicitacoes' => $solicitacoes]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar solicitações: ' . $e->getMessage());
}
?>
