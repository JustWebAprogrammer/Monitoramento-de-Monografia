<?php
require_once 'config.php';
verificarAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

// Dados básicos
$nome_completo = sanitizar($_POST['nome_completo'] ?? '');
$numero_telemovel = sanitizar($_POST['numero_telemovel'] ?? '');
$email = sanitizar($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$funcao = sanitizar($_POST['funcao'] ?? '');

// Dados específicos por função
$id_curso = (int)($_POST['id_curso'] ?? 0);
$ano_current = (int)($_POST['ano_current'] ?? 0);
$id_departamento = (int)($_POST['id_departamento'] ?? 0);

// Validações básicas
if (empty($nome_completo) || empty($numero_telemovel) || empty($email) || 
    empty($password) || empty($funcao)) {
    respostaJSON(false, 'Todos os campos obrigatórios devem ser preenchidos');
}

if (strlen($password) < 6) {
    respostaJSON(false, 'A senha deve ter pelo menos 6 caracteres');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respostaJSON(false, 'Email inválido');
}

// Validações específicas por função
if ($funcao === 'Estudante' && (!$id_curso || !$ano_current)) {
    respostaJSON(false, 'Para estudante, curso e ano atual são obrigatórios');
}

if ($funcao === 'Orientador' && !$id_departamento) {
    respostaJSON(false, 'Para orientador, departamento é obrigatório');
}

try {
    $pdo = conectarBD();

    // Verificar se email já existe
    $stmt = $pdo->prepare("SELECT id_usuario FROM usuario WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        respostaJSON(false, 'Este email já está sendo usado');
    }

    // Verificar se telefone já existe (dependendo da função)
    $tabela_telefone = '';
    switch ($funcao) {
        case 'Estudante': $tabela_telefone = 'estudante'; break;
        case 'Orientador': $tabela_telefone = 'orientador'; break;
        case 'Administrador': $tabela_telefone = 'admin'; break;
        case 'Recepcionista': $tabela_telefone = 'recepcionista'; break;
    }
    
    if ($tabela_telefone) {
        $stmt = $pdo->prepare("SELECT id_$tabela_telefone FROM $tabela_telefone WHERE numero_telemovel = ?");
        $stmt->execute([$numero_telemovel]);
        if ($stmt->fetch()) {
            respostaJSON(false, 'Este número de telefone já está sendo usado');
        }
    }

    // Verificar se curso existe (para estudantes)
    if ($funcao === 'Estudante') {
        $stmt = $pdo->prepare("SELECT id_curso FROM curso WHERE id_curso = ?");
        $stmt->execute([$id_curso]);
        if (!$stmt->fetch()) {
            respostaJSON(false, 'Curso inválido');
        }
    }

    // Iniciar transação
    $pdo->beginTransaction();

    // Hash da senha
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Inserir usuário
    $stmt = $pdo->prepare("
        INSERT INTO usuario (email, password, funcao)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$email, $hashed_password, $funcao]);
    $id_usuario = $pdo->lastInsertId();

    // Inserir na tabela específica
    switch ($funcao) {
        case 'Estudante':
            $stmt = $pdo->prepare("
                INSERT INTO estudante (nome_completo, numero_telemovel, id_curso, id_usuario, ano_current)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$nome_completo, $numero_telemovel, $id_curso, $id_usuario, $ano_current]);
            break;
            
        case 'Orientador':
            // Verificar se departamento existe
            $stmt = $pdo->prepare("SELECT id_departamento FROM departamento WHERE id_departamento = ?");
            $stmt->execute([$id_departamento]);
            if (!$stmt->fetch()) {
                respostaJSON(false, 'Departamento inválido');
            }
            
            $stmt = $pdo->prepare("
                INSERT INTO orientador (nome_completo, numero_telemovel, id_departamento, id_usuario)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$nome_completo, $numero_telemovel, $id_departamento, $id_usuario]);
            break;
            
        case 'Administrador':
            $stmt = $pdo->prepare("
                INSERT INTO admin (nome_completo, numero_telemovel, id_usuario)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$nome_completo, $numero_telemovel, $id_usuario]);
            break;
            
        case 'Recepcionista':
            $stmt = $pdo->prepare("
                INSERT INTO recepcionista (nome_completo, numero_telemovel, id_usuario)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$nome_completo, $numero_telemovel, $id_usuario]);
            break;
    }

    // Confirmar transação
    $pdo->commit();

    respostaJSON(true, 'Usuário cadastrado com sucesso!');

} catch (Exception $e) {
    if ($pdo && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    respostaJSON(false, 'Erro ao cadastrar usuário: ' . $e->getMessage());
}
?>