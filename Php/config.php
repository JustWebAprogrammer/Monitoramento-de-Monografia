<?php
// Configurações do banco de dados (baseado no arquivo SQL)
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'Preprojecto');

// Conectar ao banco de dados
function conectarBD() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8",
            DB_USER,
            DB_PASS
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch(PDOException $e) {
        die("Erro na conexão com o banco de dados: " . $e->getMessage());
    }
}

// Iniciar sessão se não estiver iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar se usuário está logado
function verificarLogin() {
    if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['funcao'])) {
        header('Location: ../Html/Login.html');
        exit();
    }
}

// Verificar se é estudante
function verificarEstudante() {
    verificarLogin();
    if ($_SESSION['funcao'] !== 'Estudante') {
        header('Location: ../Html/Login.html');
        exit();
    }
}

// Verificar se é orientador
function verificarOrientador() {
    verificarLogin();
    if ($_SESSION['funcao'] !== 'Orientador') {
        header('Location: ../Html/Login.html');
        exit();
    }
}

// Verificar se é administrador
function verificarAdmin() {
    verificarLogin();
    if ($_SESSION['funcao'] !== 'Administrador') {
        header('Location: ../Html/Login.html');
        exit();
    }
}

// Verificar se é recepcionista
function verificarRecepcionista() {
    verificarLogin();
    if ($_SESSION['funcao'] !== 'Recepcionista') {
        header('Location: ../Html/Login.html');
        exit();
    }
}

// Sanitizar entrada
function sanitizar($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Resposta JSON
function respostaJSON($success, $message = '', $data = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit();
}
?>
