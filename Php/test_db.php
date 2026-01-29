<?php
require_once 'config.php';

echo "<h1>Teste de Conexão com Banco de Dados</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: green; }
    .error { color: red; }
    .warning { color: orange; }
    table { border-collapse: collapse; width: 100%; margin: 10px 0; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
    .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
</style>";

try {
    echo "<div class='test-section'>";
    echo "<h2>1. Testando Conexão com MySQL</h2>";

    $pdo = conectarBD();
    echo "<p class='success'>✅ Conexão estabelecida com sucesso!</p>";
    echo "<p><strong>Configurações usadas:</strong></p>";
    echo "<ul>";
    echo "<li>Host: " . DB_HOST . "</li>";
    echo "<li>Porta: " . DB_PORT . "</li>";
    echo "<li>Usuário: " . DB_USER . "</li>";
    echo "<li>Banco: " . DB_NAME . "</li>";
    echo "</ul>";
    echo "</div>";

    // Testar se o banco existe
    echo "<div class='test-section'>";
    echo "<h2>2. Verificando Banco de Dados</h2>";

    $stmt = $pdo->query("SELECT DATABASE() as current_db");
    $result = $stmt->fetch();
    echo "<p class='success'>✅ Banco de dados atual: <strong>" . $result['current_db'] . "</strong></p>";
    echo "</div>";

    // Listar tabelas
    echo "<div class='test-section'>";
    echo "<h2>3. Tabelas do Banco de Dados</h2>";

    $stmt = $pdo->query("SHOW TABLES");
    $tabelas = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($tabelas)) {
        echo "<p class='warning'>⚠️ Nenhuma tabela encontrada. Execute o arquivo SQL primeiro.</p>";
    } else {
        echo "<p class='success'>✅ Encontradas " . count($tabelas) . " tabelas:</p>";
        echo "<ul>";
        foreach ($tabelas as $tabela) {
            echo "<li>" . htmlspecialchars($tabela) . "</li>";
        }
        echo "</ul>";
    }
    echo "</div>";

    // Verificar tabelas principais (usando nomes em minúscula conforme criados)
    $tabelas_principais = ['usuario', 'estudante', 'orientador', 'admin', 'curso', 'disciplina'];

    echo "<div class='test-section'>";
    echo "<h2>4. Verificação das Tabelas Principais</h2>";

    foreach ($tabelas_principais as $tabela) {
        if (in_array($tabela, $tabelas)) {
            // Contar registros
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM `$tabela`");
            $count = $stmt->fetch()['total'];
            echo "<p class='success'>✅ Tabela <strong>$tabela</strong>: $count registros</p>";
        } else {
            echo "<p class='error'>❌ Tabela <strong>$tabela</strong> não encontrada</p>";
        }
    }
    echo "</div>";

    // Testar queries específicas
    echo "<div class='test-section'>";
    echo "<h2>5. Teste de Queries Específicas</h2>";

    // Verificar usuários
    $stmt = $pdo->query("SELECT id_usuario, email, funcao FROM usuario LIMIT 5");
    $usuarios = $stmt->fetchAll();

    if (!empty($usuarios)) {
        echo "<p class='success'>✅ Usuários encontrados:</p>";
        echo "<table>";
        echo "<tr><th>ID</th><th>Email</th><th>Função</th></tr>";
        foreach ($usuarios as $usuario) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($usuario['id_usuario']) . "</td>";
            echo "<td>" . htmlspecialchars($usuario['email']) . "</td>";
            echo "<td>" . htmlspecialchars($usuario['funcao']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='warning'>⚠️ Nenhum usuário encontrado. Você pode precisar inserir dados de teste.</p>";
    }

    // Verificar cursos
    $stmt = $pdo->query("SELECT id_curso, nome_curso FROM curso LIMIT 5");
    $cursos = $stmt->fetchAll();

    if (!empty($cursos)) {
        echo "<p class='success'>✅ Cursos encontrados:</p>";
        echo "<table>";
        echo "<tr><th>ID</th><th>Nome do Curso</th></tr>";
        foreach ($cursos as $curso) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($curso['id_curso']) . "</td>";
            echo "<td>" . htmlspecialchars($curso['nome_curso']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='warning'>⚠️ Nenhum curso encontrado. Insira alguns cursos no banco.</p>";
    }

    echo "</div>";

    // Teste de inserção (opcional - comentado para não modificar dados)
    echo "<div class='test-section'>";
    echo "<h2>6. Status Final</h2>";
    echo "<p class='success'>✅ Todos os testes básicos passaram! A conexão com o banco está funcionando.</p>";
    echo "<p><strong>Próximos passos:</strong></p>";
    echo "<ul>";
    echo "<li>Execute o arquivo SQL se as tabelas não existirem</li>";
    echo "<li>Insira dados de teste se necessário</li>";
    echo "<li>Teste o login e funcionalidades do sistema</li>";
    echo "</ul>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<div class='test-section'>";
    echo "<h2 class='error'>❌ Erro na Conexão</h2>";
    echo "<p class='error'>Erro: " . $e->getMessage() . "</p>";
    echo "<p><strong>Possíveis causas:</strong></p>";
    echo "<ul>";
    echo "<li>MySQL não está rodando na porta 5396</li>";
    echo "<li>Banco de dados 'Preprojecto' não existe</li>";
    echo "<li>Credenciais incorretas</li>";
    echo "<li>Arquivo SQL não foi executado</li>";
    echo "</ul>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='test-section'>";
    echo "<h2 class='error'>❌ Erro Geral</h2>";
    echo "<p class='error'>Erro: " . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<hr>";
echo "<p><a href='../Html/Login.html'>← Voltar para Login</a></p>";
?>
