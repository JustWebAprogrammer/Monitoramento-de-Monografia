<?php
require_once 'config.php';
verificarEstudante();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$nome_completo = sanitizar($_POST['nome_completo'] ?? '');
$email = sanitizar($_POST['email'] ?? '');
$numero_telemovel = sanitizar($_POST['numero_telemovel'] ?? '');

if (empty($nome_completo) || empty($email) || empty($numero_telemovel)) {
    respostaJSON(false, 'Todos os campos são obrigatórios');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respostaJSON(false, 'Email inválido');
}

try {
    $pdo = conectarBD();
    $id_usuario = $_SESSION['id_usuario'];

    // Verificar se email já existe (exceto para o próprio usuário)
    $stmt = $pdo->prepare("SELECT id_usuario FROM usuario WHERE email = ? AND id_usuario != ?");
    $stmt->execute([$email, $id_usuario]);
    if ($stmt->fetch()) {
        respostaJSON(false, 'Este email já está sendo usado por outro usuário');
    }

    // Atualizar dados do usuário
    $stmt = $pdo->prepare("UPDATE usuario SET email = ? WHERE id_usuario = ?");
    $stmt->execute([$email, $id_usuario]);

    // Atualizar dados do estudante
    $stmt = $pdo->prepare("UPDATE estudante SET nome_completo = ?, numero_telemovel = ? WHERE id_usuario = ?");
    $stmt->execute([$nome_completo, $numero_telemovel, $id_usuario]);

    respostaJSON(true, 'Perfil atualizado com sucesso');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao atualizar perfil: ' . $e->getMessage());
}
?>
