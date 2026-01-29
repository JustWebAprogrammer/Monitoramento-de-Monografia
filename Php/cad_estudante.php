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
$id_curso = (int)($_POST['id_curso'] ?? 0);
$ano_current = (int)($_POST['ano_current'] ?? 0);

if (empty($nome_completo) || empty($numero_telemovel) || empty($email) ||
    empty($password) || empty($confirm_password) || !$id_curso || !$ano_current) {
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
    $stmt = $pdo->prepare("SELECT id_estudante FROM estudante WHERE numero_telemovel = ?");
    $stmt->execute([$numero_telemovel]);
    if ($stmt->fetch()) {
        respostaJSON(false, 'Este número de telefone já está sendo usado');
    }

    // Verificar se curso existe
    $stmt = $pdo->prepare("SELECT id_curso FROM curso WHERE id_curso = ?");
    $stmt->execute([$id_curso]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Curso inválido');
    }

    // Iniciar transação
    $pdo->beginTransaction();

    // Hash da senha
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Inserir usuário
    $stmt = $pdo->prepare("
        INSERT INTO usuario (email, password, funcao)
        VALUES (?, ?, 'Estudante')
    ");
    $stmt->execute([$email, $hashed_password]);
    $id_usuario = $pdo->lastInsertId();

    // Inserir estudante
    $stmt = $pdo->prepare("
        INSERT INTO estudante (nome_completo, numero_telemovel, id_curso, id_usuario, ano_current)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$nome_completo, $numero_telemovel, $id_curso, $id_usuario, $ano_current]);

    // Confirmar transação
    $pdo->commit();

    // Fazer login automático
    $_SESSION['id_usuario'] = $id_usuario;
    $_SESSION['funcao'] = 'Estudante';
    $_SESSION['id_perfil'] = $pdo->lastInsertId();

    respostaJSON(true, 'Estudante cadastrado com sucesso! Redirecionando...', ['redirect' => '../Html/dashboard_estudante.html']);

} catch (Exception $e) {
    if ($pdo && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    respostaJSON(false, 'Erro ao cadastrar estudante: ' . $e->getMessage());
}
?>
