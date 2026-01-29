<?php
require_once 'config.php';
verificarEstudante();

try {
    $pdo = conectarBD();
    $id_estudante = $_SESSION['id_perfil'];

    // Buscar dados do estudante com informações do curso
    $stmt = $pdo->prepare("
        SELECT
            e.nome_completo,
            e.numero_telemovel,
            e.ano_current,
            e.estado,
            u.email,
            c.nome_curso
        FROM estudante e
        JOIN usuario u ON e.id_usuario = u.id_usuario
        JOIN curso c ON e.id_curso = c.id_curso
        WHERE e.id_estudante = ?
    ");
    $stmt->execute([$id_estudante]);
    $estudante = $stmt->fetch();

    if (!$estudante) {
        respostaJSON(false, 'Estudante não encontrado');
    }

    respostaJSON(true, 'Dados carregados com sucesso', ['estudante' => $estudante]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar dados: ' . $e->getMessage());
}
?>
