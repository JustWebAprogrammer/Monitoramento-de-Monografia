<?php
require_once 'config.php';

try {
    $pdo = conectarBD();

    // Buscar todos os cursos
    $stmt = $pdo->query("SELECT id_curso, nome_curso FROM curso ORDER BY nome_curso");
    $cursos = $stmt->fetchAll();

    respostaJSON(true, 'Cursos carregados com sucesso', ['cursos' => $cursos]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar cursos: ' . $e->getMessage());
}
?>
