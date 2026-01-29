<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Html/Login.html');
    exit();
}

$nome_completo = sanitizar($_POST['nome_completo'] ?? '');
$numero_telemovel = sanitizar($_POST['numero_telemovel'] ?? '');
$email = sanitizar($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$id_departamento = $_POST['id_departamento'] ?? null;

if (empty($nome_completo) || empty($numero_telemovel) || empty($email) ||
    empty($password) || empty($confirm_password) || empty($id_departamento)) {
    respostaJSON(false, 'Todos os campos são obrigatórios');
}

if ($password !== $confirm_password) {
    respostaJSON(false, 'As senhas não coincidem');
}

if (strlen($password) < 6) {
    respostaJSON(false, 'A senha deve ter pelo menos 6 caracteres');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respostaJSON(false, 'Email inválido');
}

try {
    $pdo = conectarBD();

    // Verificar se email já existe
    $stmt = $pdo->prepare("SELECT id_usuario FROM usuario WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        respostaJSON(false, 'Este email já está sendo usado');
    }

    // Verificar se telefone já existe
    $stmt = $pdo->prepare("SELECT id_orientador FROM orientador WHERE numero_telemovel = ?");
    $stmt->execute([$numero_telemovel]);
    if ($stmt->fetch()) {
        respostaJSON(false, 'Este número de telefone já está sendo usado');
    }

    // Verificar se departamento existe
    $stmt = $pdo->prepare("SELECT id_departamento FROM departamento WHERE id_departamento = ?");
    $stmt->execute([$id_departamento]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Departamento inválido');
    }

    // Iniciar transação
    $pdo->beginTransaction();

    // Hash da senha
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Inserir usuário
    $stmt = $pdo->prepare("
        INSERT INTO usuario (email, password, funcao)
        VALUES (?, ?, 'Orientador')
    ");
    $stmt->execute([$email, $hashed_password]);
    $id_usuario = $pdo->lastInsertId();

    // Inserir orientador
    $stmt = $pdo->prepare("
        INSERT INTO orientador (nome_completo, numero_telemovel, id_departamento, id_usuario)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$nome_completo, $numero_telemovel, $id_departamento, $id_usuario]);

    // Confirmar transação
    $pdo->commit();

    respostaJSON(true, 'Orientador cadastrado com sucesso! Faça login para acessar o sistema.');

} catch (Exception $e) {
    if ($pdo && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    respostaJSON(false, 'Erro ao cadastrar orientador: ' . $e->getMessage());
}
?>
