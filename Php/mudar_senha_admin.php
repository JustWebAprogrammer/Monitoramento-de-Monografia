<?php
require_once 'config.php';
verificarAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$id_usuario = (int)($_POST['id_usuario'] ?? 0);
$nova_senha = $_POST['nova_senha'] ?? '';
$confirmar_senha = $_POST['confirmar_senha'] ?? '';

if (!$id_usuario) {
    respostaJSON(false, 'ID do usuário é obrigatório');
}

if (empty($nova_senha) || empty($confirmar_senha)) {
    respostaJSON(false, 'Nova senha e confirmação são obrigatórias');
}

if ($nova_senha !== $confirmar_senha) {
    respostaJSON(false, 'As senhas não coincidem');
}

if (strlen($nova_senha) < 6) {
    respostaJSON(false, 'A senha deve ter pelo menos 6 caracteres');
}

try {
    $pdo = conectarBD();

    // Verificar se usuário existe
    $stmt = $pdo->prepare("SELECT id_usuario FROM usuario WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);
    
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Usuário não encontrado');
    }

    // Hash da nova senha
    $hashed_password = password_hash($nova_senha, PASSWORD_DEFAULT);

    // Atualizar senha
    $stmt = $pdo->prepare("UPDATE usuario SET password = ? WHERE id_usuario = ?");
    $stmt->execute([$hashed_password, $id_usuario]);

    respostaJSON(true, 'Senha alterada com sucesso!');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao alterar senha: ' . $e->getMessage());
}
?>