<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Html/Login.html');
    exit();
}

$email = sanitizar($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    respostaJSON(false, 'Email e senha são obrigatórios');
}

try {
    $pdo = conectarBD();

    // Buscar usuário por email
    $stmt = $pdo->prepare("
        SELECT u.id_usuario, u.password, u.funcao,
               CASE
                   WHEN u.funcao = 'Estudante' THEN e.id_estudante
                   WHEN u.funcao = 'Orientador' THEN o.id_orientador
                   WHEN u.funcao = 'Administrador' THEN a.id_admin
                   WHEN u.funcao = 'Recepcionista' THEN r.id_recepcionista
               END as id_perfil
        FROM usuario u
        LEFT JOIN estudante e ON u.id_usuario = e.id_usuario
        LEFT JOIN orientador o ON u.id_usuario = o.id_usuario
        LEFT JOIN admin a ON u.id_usuario = a.id_usuario
        LEFT JOIN recepcionista r ON u.id_usuario = r.id_usuario
        WHERE u.email = ?
    ");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        respostaJSON(false, 'Email não encontrado');
    }

    // Verificar senha
    if (!password_verify($password, $usuario['password'])) {
        respostaJSON(false, 'Senha incorreta');
    }

    // Criar sessão
    $_SESSION['id_usuario'] = $usuario['id_usuario'];
    $_SESSION['funcao'] = $usuario['funcao'];
    $_SESSION['id_perfil'] = $usuario['id_perfil'];

    // Redirecionar baseado na função
    switch ($usuario['funcao']) {
        case 'Estudante':
            respostaJSON(true, 'Login realizado com sucesso', ['redirect' => '../Html/dashboard_estudante.html']);
            break;
        case 'Orientador':
            respostaJSON(true, 'Login realizado com sucesso', ['redirect' => '../Html/dashboard_orientador.html']);
            break;
        case 'Administrador':
            respostaJSON(true, 'Login realizado com sucesso', ['redirect' => '../Html/dashboard_admin.html']);
            break;
        case 'Recepcionista':
            respostaJSON(true, 'Login realizado com sucesso', ['redirect' => '../Html/dashboard_recepcionista.html']);
            break;
        default:
            respostaJSON(false, 'Tipo de usuário não reconhecido');
    }

} catch (Exception $e) {
    respostaJSON(false, 'Erro no servidor: ' . $e->getMessage());
}
?>
