<?php
require_once 'config.php';
verificarOrientador();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$nome_completo = sanitizar($_POST['nome_completo'] ?? '');
$numero_telemovel = sanitizar($_POST['numero_telemovel'] ?? '');
$id_departamento = $_POST['id_departamento'] ?? null;

if (empty($nome_completo) || empty($numero_telemovel) || empty($id_departamento)) {
    respostaJSON(false, 'Todos os campos são obrigatórios');
}

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Verificar se telefone já existe (exceto para o próprio usuário)
    $stmt = $pdo->prepare("SELECT id_orientador FROM orientador WHERE numero_telemovel = ? AND id_orientador != ?");
    $stmt->execute([$numero_telemovel, $id_orientador]);
    if ($stmt->fetch()) {
        respostaJSON(false, 'Este número de telefone já está sendo usado por outro orientador');
    }

    // Verificar se departamento existe
    $stmt = $pdo->prepare("SELECT id_departamento FROM departamento WHERE id_departamento = ?");
    $stmt->execute([$id_departamento]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Departamento inválido');
    }

    // Atualizar dados do orientador
    $stmt = $pdo->prepare("UPDATE orientador SET nome_completo = ?, numero_telemovel = ?, id_departamento = ? WHERE id_orientador = ?");
    $stmt->execute([$nome_completo, $numero_telemovel, $id_departamento, $id_orientador]);

    respostaJSON(true, 'Perfil atualizado com sucesso');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao atualizar perfil: ' . $e->getMessage());
}
?>
