<?php
require_once 'config.php';
verificarEstudante();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$titulo = sanitizar($_POST['titulo'] ?? '');
$descricao = sanitizar($_POST['descricao'] ?? '');

if (empty($titulo)) {
    respostaJSON(false, 'Título é obrigatório');
}

try {
    $pdo = conectarBD();
    $id_estudante = $_SESSION['id_perfil'];

    // Verificar se já existe uma pré-monografia submetida
    $stmt = $pdo->prepare("SELECT id_pre_monografia FROM premonografia WHERE id_estudante = ? AND estado != 'Rejeitada'");
    $stmt->execute([$id_estudante]);
    if ($stmt->fetch()) {
        respostaJSON(false, 'Você já possui uma pré-monografia em análise. Aguarde a avaliação antes de enviar uma nova.');
    }

    // Processar arquivo se foi enviado
    $caminho_arquivo = null;
    $nome_arquivo = null;
    $tipo_arquivo = null;
    $tamanho_arquivo = 0;

    if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] === UPLOAD_ERR_OK) {
        $arquivo = $_FILES['arquivo'];

        // Validar tipo de arquivo
        $tipos_permitidos = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        if (!in_array($arquivo['type'], $tipos_permitidos)) {
            respostaJSON(false, 'Tipo de arquivo não permitido. Use apenas PDF, DOC ou DOCX.');
        }

        // Validar tamanho (máximo 10MB)
        if ($arquivo['size'] > 10 * 1024 * 1024) {
            respostaJSON(false, 'Arquivo muito grande. Máximo permitido: 10MB.');
        }

        // Criar diretório se não existir
        $diretorio_upload = '../uploads/premonografias/';
        if (!is_dir($diretorio_upload)) {
            mkdir($diretorio_upload, 0755, true);
        }

        // Gerar nome único para o arquivo
        $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
        $nome_unico = uniqid('premono_' . $id_estudante . '_') . '.' . $extensao;
        $caminho_completo = $diretorio_upload . $nome_unico;

        // Mover arquivo
        if (!move_uploaded_file($arquivo['tmp_name'], $caminho_completo)) {
            respostaJSON(false, 'Erro ao salvar arquivo.');
        }

        $caminho_arquivo = $caminho_completo;
        $nome_arquivo = $arquivo['name'];
        $tipo_arquivo = $extensao;
        $tamanho_arquivo = $arquivo['size'];
    }

    // Buscar orientador do estudante (usar o primeiro disponível por enquanto)
    $stmt = $pdo->prepare("SELECT id_orientador FROM orientador LIMIT 1");
    $stmt->execute();
    $orientador = $stmt->fetch();

    if (!$orientador) {
        respostaJSON(false, 'Nenhum orientador disponível no sistema.');
    }

    // Inserir pré-monografia
    $stmt = $pdo->prepare("
        INSERT INTO premonografia (
            id_estudante, id_orientador, titulo, descricao,
            nome_arquivo, caminho_arquivo, tipo_arquivo, tamanho_arquivo
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $id_estudante,
        $orientador['id_orientador'],
        $titulo,
        $descricao,
        $nome_arquivo,
        $caminho_arquivo,
        $tipo_arquivo,
        $tamanho_arquivo
    ]);

    respostaJSON(true, 'Pré-monografia enviada com sucesso!');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao enviar pré-monografia: ' . $e->getMessage());
}
?>
