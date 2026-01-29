<?php
require_once 'config.php';
verificarAdmin();

if (!isset($_GET['id_curso'])) {
    respostaJSON(false, 'ID do curso não fornecido');
}

$id_curso = (int)$_GET['id_curso'];

try {
    $pdo = conectarBD();

    // Buscar informações do curso
    $stmt = $pdo->prepare("
        SELECT 
            c.id_curso,
            c.nome_curso,
            c.duracao_anos,
            c.id_preco,
            c.id_departamento,
            p.descricao as tipo_preco,
            p.valor as valor_preco
        FROM curso c
        LEFT JOIN precos p ON c.id_preco = p.id_preco
        WHERE c.id_curso = ?
    ");
    $stmt->execute([$id_curso]);
    $curso = $stmt->fetch();

    if (!$curso) {
        respostaJSON(false, 'Curso não encontrado');
    }

    respostaJSON(true, 'Dados do curso carregados com sucesso', ['curso' => $curso]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar dados do curso: ' . $e->getMessage());
}
?>