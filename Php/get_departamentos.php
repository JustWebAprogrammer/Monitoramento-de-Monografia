<?php
require_once 'config.php';

try {
    $pdo = conectarBD();

    // Buscar todos os departamentos
    $stmt = $pdo->prepare("SELECT id_departamento, nome_departamento FROM departamento ORDER BY nome_departamento");
    $stmt->execute();
    $departamentos = $stmt->fetchAll();

    respostaJSON(true, 'Departamentos carregados com sucesso', ['departamentos' => $departamentos]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar departamentos: ' . $e->getMessage());
}
?>
