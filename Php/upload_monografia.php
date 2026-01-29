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

    // Verificar se já existe uma monografia submetida
    $stmt = $pdo->prepare("SELECT id_monografia FROM monografia WHERE id_estudante = ? AND estado != 'Rejeitada'");
    $stmt->execute([$id_estudante]);
    if ($stmt->fetch()) {
        respostaJSON(false, 'Você já possui uma monografia em análise. Aguarde a avaliação antes de enviar uma nova.');
    }

    // Verificar se existe pré-monografia aprovada
    $stmt = $pdo->prepare("SELECT id_pre_monografia FROM premonografia WHERE id_estudante = ? AND estado = 'Aprovada' ORDER BY data_envio DESC LIMIT 1");
    $stmt->execute([$id_estudante]);
    $premonografia = $stmt->fetch();

    if (!$premonografia) {
        respostaJSON(false, 'Você precisa ter uma pré-monografia aprovada antes de submeter a monografia final.');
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

        // Validar tamanho (máximo 15MB para monografia final)
        if ($arquivo['size'] > 15 * 1024 * 1024) {
            respostaJSON(false, 'Arquivo muito grande. Máximo permitido: 15MB.');
        }

        // Criar diretório se não existir
        $diretorio_upload = '../uploads/monografias/';
        if (!is_dir($diretorio_upload)) {
            mkdir($diretorio_upload, 0755, true);
        }

        // Gerar nome único para o arquivo
        $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
        $nome_unico = uniqid('mono_' . $id_estudante . '_') . '.' . $extensao;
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

    // Buscar orientador da pré-monografia aprovada
    $stmt = $pdo->prepare("SELECT id_orientador FROM premonografia WHERE id_pre_monografia = ?");
    $stmt->execute([$premonografia['id_pre_monografia']]);
    $orientador = $stmt->fetch();

    // Inserir monografia
    $stmt = $pdo->prepare("
        INSERT INTO monografia (
            id_estudante, id_pre_monografia, id_orientador, titulo, descricao,
            nome_arquivo, caminho_arquivo, tipo_arquivo, tamanho_arquivo
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $id_estudante,
        $premonografia['id_pre_monografia'],
        $orientador['id_orientador'],
        $titulo,
        $descricao,
        $nome_arquivo,
        $caminho_arquivo,
        $tipo_arquivo,
        $tamanho_arquivo
    ]);

    respostaJSON(true, 'Monografia enviada com sucesso!');

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao enviar monografia: ' . $e->getMessage());
}
?>
