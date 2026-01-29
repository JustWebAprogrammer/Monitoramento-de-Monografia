<?php
require_once 'config.php';
verificarOrientador();

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Buscar solicitações pendentes para o orientador
    $stmt = $pdo->prepare("
        SELECT
            s.id_solicitacao,
            s.mensagem,
            s.data_solicitacao,
            e.nome_completo as nome_estudante,
            e.numero_telemovel as telefone_estudante,
            c.nome_curso
        FROM solicitacao_orientacao s
        JOIN estudante e ON s.id_estudante = e.id_estudante
        JOIN curso c ON e.id_curso = c.id_curso
        WHERE s.id_orientador = ? AND s.estado = 'Pendente'
        ORDER BY s.data_solicitacao ASC
    ");
    $stmt->execute([$id_orientador]);
    $solicitacoes = $stmt->fetchAll();

    respostaJSON(true, 'Solicitações carregadas com sucesso', ['solicitacoes' => $solicitacoes]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar solicitações: ' . $e->getMessage());
}
?>
