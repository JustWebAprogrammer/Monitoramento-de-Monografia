// Dashboard Administrador - JavaScript

// Carregar dados quando a página carrega
document.addEventListener('DOMContentLoaded', function() {
    carregarDadosAdmin();
    configurarEventos();
});

// Configurar eventos dos formulários
function configurarEventos() {
    // Formulário de edição de perfil
    const formEditar = document.getElementById('form-editar-perfil');
    if (formEditar) {
        formEditar.addEventListener('submit', function(e) {
            e.preventDefault();
            salvarEdicaoPerfil();
        });
    }

    // Formulário de usuário
    const formUsuario = document.getElementById('form-usuario');
    if (formUsuario) {
        formUsuario.addEventListener('submit', function(e) {
            e.preventDefault();
            salvarUsuario();
        });
    }

    // Formulário de curso
    const formCurso = document.getElementById('form-curso');
    if (formCurso) {
        formCurso.addEventListener('submit', function(e) {
            e.preventDefault();
            salvarCurso();
        });
    }

    // Formulário de disciplina
    const formDisciplina = document.getElementById('form-disciplina');
    if (formDisciplina) {
        formDisciplina.addEventListener('submit', function(e) {
            e.preventDefault();
            salvarDisciplina();
        });
    }

    // Filtro de usuários
    const filtroFuncao = document.getElementById('filtro-funcao');
    if (filtroFuncao) {
        filtroFuncao.addEventListener('change', filtrarUsuarios);
    }
}

// Carregar dados do administrador
function carregarDadosAdmin() {
    fetch('../Php/get_dados_admin.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                preencherDadosAdmin(data.data.admin);
                carregarEstatisticasAdmin();
                carregarTodosUsuarios();
                carregarCursosAdmin();
                carregarDisciplinasAdmin();
            } else {
                alert('Erro ao carregar dados: ' + data.message);
                window.location.href = '../Html/Login.html';
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao conectar com o servidor');
        });
}

// Preencher dados do administrador
function preencherDadosAdmin(admin) {
    document.getElementById('nome-admin').textContent = admin.nome_completo;
    document.getElementById('info-nome').textContent = admin.nome_completo;
    document.getElementById('info-email').textContent = admin.email;
    document.getElementById('info-telefone').textContent = admin.numero_telemovel;
}

// Carregar estatísticas do administrador
function carregarEstatisticasAdmin() {
    fetch('../Php/get_estatisticas_admin.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const stats = data.data.estatisticas;
                document.getElementById('stat-estudantes').textContent = stats.total_estudantes;
                document.getElementById('stat-orientadores').textContent = stats.total_orientadores;
                document.getElementById('stat-cursos').textContent = stats.total_cursos;
                document.getElementById('stat-disciplinas').textContent = stats.total_disciplinas;
                document.getElementById('stat-premonografias').textContent =
                    stats.premonografias_submetidas + stats.premonografias_revisao +
                    stats.premonografias_aprovadas + stats.premonografias_rejeitadas;
                document.getElementById('stat-monografias').textContent =
                    stats.monografias_submetidas + stats.monografias_revisao +
                    stats.monografias_aprovadas + stats.monografias_rejeitadas + stats.monografias_defendidas;
                document.getElementById('stat-certificados').textContent = stats.certificados_emitidos;
                document.getElementById('stat-pagamentos').textContent = stats.pagamentos_pendentes;
            }
        })
        .catch(error => console.error('Erro ao carregar estatísticas:', error));
}

// Carregar todos os usuários
function carregarTodosUsuarios() {
    const container = document.getElementById('lista-usuarios');
    container.innerHTML = '<div class="loading">Carregando usuários...</div>';

    fetch('../Php/get_todos_usuarios.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.usuarios.length > 0) {
                container.innerHTML = data.data.usuarios.map(usuario => `
                    <div class="user-card">
                        <div class="user-info">
                            <h4>${usuario.nome_completo}</h4>
                            <p><strong>Email:</strong> ${usuario.email}</p>
                            <p><strong>Telefone:</strong> ${usuario.numero_telemovel}</p>
                            <span class="status-badge status-${usuario.funcao.toLowerCase()}">${usuario.funcao}</span>
                            ${usuario.info_adicional ? `<p><strong>${usuario.funcao === 'Estudante' ? 'Curso' : 'Especialidade'}:</strong> ${usuario.info_adicional}</p>` : ''}
                            <p><strong>Data Cadastro:</strong> ${formatarData(usuario.data_criacao)}</p>
                        </div>
                        <div class="btn-actions">
                            <button class="btn-edit-user" onclick="editarUsuario(${usuario.id_usuario})">Editar</button>
                            <button class="btn-delete" onclick="excluirUsuario(${usuario.id_usuario}, '${usuario.funcao}')">Excluir</button>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhum usuário encontrado.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar usuários:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar usuários.</p></div>';
        });
}

// Carregar cursos para administração
function carregarCursosAdmin() {
    const container = document.getElementById('lista-cursos');
    container.innerHTML = '<div class="loading">Carregando cursos...</div>';

    fetch('../Php/get_cursos_admin.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.cursos.length > 0) {
                container.innerHTML = data.data.cursos.map(curso => `
                    <div class="course-card">
                        <div class="course-info">
                            <h4>${curso.nome_curso}</h4>
                            <p><strong>Duração:</strong> ${curso.duracao_anos} anos</p>
                            <p><strong>Preço:</strong> ${curso.tipo_preco} - ${curso.valor_preco} Kz</p>
                            <p><strong>Disciplinas:</strong> ${curso.total_disciplinas}</p>
                            <p><strong>Estudantes Matriculados:</strong> ${curso.total_estudantes}</p>
                        </div>
                        <div class="btn-actions">
                            <button class="btn-edit-course" onclick="editarCurso(${curso.id_curso})">Editar</button>
                            <button class="btn-delete" onclick="excluirCurso(${curso.id_curso})">Excluir</button>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhum curso encontrado.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar cursos:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar cursos.</p></div>';
        });
}

// Carregar disciplinas para administração
function carregarDisciplinasAdmin() {
    const container = document.getElementById('lista-disciplinas-admin');
    container.innerHTML = '<div class="loading">Carregando disciplinas...</div>';

    fetch('../Php/get_disciplinas_admin.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.disciplinas.length > 0) {
                container.innerHTML = data.data.disciplinas.map(disciplina => `
                    <div class="discipline-card">
                        <div class="discipline-info">
                            <h4>${disciplina.nome_disciplina}</h4>
                            <p><strong>Curso:</strong> ${disciplina.nome_curso}</p>
                            <p><strong>Ano:</strong> ${disciplina.ano}º</p>
                            <p><strong>Semestre:</strong> ${disciplina.semestre}</p>
                            <p><strong>Matrículas:</strong> ${disciplina.total_matriculas}</p>
                        </div>
                        <div class="btn-actions">
                            <button class="btn-edit-discipline" onclick="editarDisciplina(${disciplina.id_disciplina})">Editar</button>
                            <button class="btn-delete" onclick="excluirDisciplina(${disciplina.id_disciplina})">Excluir</button>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhuma disciplina encontrada.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar disciplinas:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar disciplinas.</p></div>';
        });
}

// Filtrar usuários por função
function filtrarUsuarios() {
    const filtro = document.getElementById('filtro-funcao').value;
    const cards = document.querySelectorAll('.user-card');

    cards.forEach(card => {
        const statusBadge = card.querySelector('.status-badge');
        if (!statusBadge) return;

        const funcao = statusBadge.textContent;
        if (filtro === '' || funcao === filtro) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Funções de edição de perfil
function editarPerfil() {
    const nome = document.getElementById('info-nome').textContent;
    const email = document.getElementById('info-email').textContent;
    const telefone = document.getElementById('info-telefone').textContent;

    document.querySelector('#form-editar-perfil input[name="nome_completo"]').value = nome;
    document.querySelector('#form-editar-perfil input[name="email"]').value = email;
    document.querySelector('#form-editar-perfil input[name="numero_telemovel"]').value = telefone;

    document.getElementById('modal-editar').style.display = 'block';
}

function fecharModal() {
    document.getElementById('modal-editar').style.display = 'none';
}

function salvarEdicaoPerfil() {
    const formData = new FormData(document.getElementById('form-editar-perfil'));

    fetch('../Php/editar_perfil_admin.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Perfil atualizado com sucesso!');
            fecharModal();
            carregarDadosAdmin();
        } else {
            alert('Erro ao atualizar perfil: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Funções para usuários
function adicionarUsuario() {
    console.log('Função adicionarUsuario() chamada');
    
    document.getElementById('modal-usuario-title').textContent = 'Adicionar Usuário';
    document.getElementById('form-usuario').reset();
    document.getElementById('campo-password').style.display = 'block';
    document.getElementById('campo-password').required = true;
    document.querySelector('#form-usuario input[name="id_usuario"]').value = '';
    
    console.log('Chamando alterarCamposUsuario()...');
    alterarCamposUsuario();
    
    // NÃO chamar carregarCursosParaUsuario() aqui
    // Ela será chamada automaticamente quando o usuário selecionar "Estudante"
    // ou via alterarCamposUsuario() se necessário
    
    document.getElementById('modal-usuario').style.display = 'block';
    console.log('Modal de usuário aberto');
}

async function editarUsuario(idUsuario) {
    try {
        const response = await fetch(`../Php/get_detalhes_usuario.php?id_usuario=${idUsuario}`);
        const data = await response.json();
        
        if (data.success) {
            const usuario = data.data.usuario;
            document.getElementById('modal-usuario-title').textContent = 'Editar Usuário';
            document.getElementById('campo-password').style.display = 'none';
            document.getElementById('campo-password').required = false;
            
            // Preencher formulário
            document.querySelector('#form-usuario input[name="id_usuario"]').value = usuario.id_usuario;
            document.querySelector('#form-usuario select[name="funcao"]').value = usuario.funcao;
            document.querySelector('#form-usuario input[name="nome_completo"]').value = usuario.nome_completo;
            document.querySelector('#form-usuario input[name="email"]').value = usuario.email;
            document.querySelector('#form-usuario input[name="numero_telemovel"]').value = usuario.numero_telemovel;
            
            // Alterar campos específicos
            alterarCamposUsuario();
            
            // Preencher campos específicos
            if (usuario.funcao === 'Estudante') {
                // Aguardar um pouco para o select ser criado
                await new Promise(resolve => setTimeout(resolve, 50));
                
                // Carregar cursos
                await carregarCursosParaUsuario();
                
                // Aguardar mais um pouco para as opções serem carregadas
                await new Promise(resolve => setTimeout(resolve, 50));
                
                // Definir valor do curso
                const selectCurso = document.querySelector('#form-usuario select[name="id_curso"]');
                if (selectCurso && usuario.id_curso) {
                    selectCurso.value = usuario.id_curso;
                }
                
                // Definir outros campos
                document.querySelector('#form-usuario input[name="ano_current"]').value = usuario.ano_current;
                if (usuario.estado) {
                    document.querySelector('#form-usuario select[name="estado"]').value = usuario.estado;
                }
            } else if (usuario.funcao === 'Orientador') {
                // Aguardar um pouco para o select ser criado
                await new Promise(resolve => setTimeout(resolve, 50));
                
                // Carregar departamentos
                await carregarDepartamentosParaUsuario();
                
                // Aguardar mais um pouco para as opções serem carregadas
                await new Promise(resolve => setTimeout(resolve, 50));
                
                // Definir valor do departamento
                const selectDept = document.querySelector('#form-usuario select[name="id_departamento"]');
                if (selectDept && usuario.id_departamento) {
                    selectDept.value = usuario.id_departamento;
                }
            }
            
            document.getElementById('modal-usuario').style.display = 'block';
        } else {
            alert('Erro ao carregar dados do usuário: ' + data.message);
        }
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    }
}

function excluirUsuario(idUsuario, funcao) {
    if (confirm(`Tem certeza que deseja excluir este ${funcao.toLowerCase()}? Esta ação não pode ser desfeita.`)) {
        const formData = new FormData();
        formData.append('id_usuario', idUsuario);
        formData.append('funcao', funcao);

        fetch('../Php/excluir_usuario_admin.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Usuário excluído com sucesso!');
                carregarTodosUsuarios();
                carregarEstatisticasAdmin();
            } else {
                alert('Erro ao excluir usuário: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao conectar com o servidor');
        });
    }
}

function alterarCamposUsuario() {
    const funcao = document.getElementById('select-funcao').value;
    const camposEspecificos = document.getElementById('campos-especificos');

    camposEspecificos.innerHTML = '';

    if (funcao === 'Estudante') {
        camposEspecificos.innerHTML = `
            <select name="id_curso" required>
                <option value="">Selecione o curso</option>
                <!-- Opções serão carregadas dinamicamente -->
            </select>
            <input type="number" name="ano_current" placeholder="Ano Atual (1-5)" min="1" max="5" required>
            <select name="estado">
                <option value="">Estado do estudante</option>
                <option value="Em Curso">Em Curso</option>
                <option value="Finalizado">Finalizado</option>
                <option value="Desistente">Desistente</option>
            </select>
        `;
        // Carregar cursos após criar o select
        setTimeout(() => {
            carregarCursosParaUsuario();
        }, 100);
    } else if (funcao === 'Orientador') {
        camposEspecificos.innerHTML = `
            <select name="id_departamento" required>
                <option value="">Selecione o departamento</option>
                <!-- Opções carregadas dinamicamente -->
            </select>
        `;
        // Carregar departamentos após criar o select
        setTimeout(() => {
            carregarDepartamentosParaUsuario();
        }, 100);
    }
}

async function carregarCursosParaUsuario() {
    const select = document.querySelector('#form-usuario select[name="id_curso"]');
    if (!select) {
        console.error('Select de cursos não encontrado!');
        return;
    }
    
    console.log('Carregando cursos para usuário...');
    select.innerHTML = '<option value="">Carregando cursos...</option>';
    
    try {
        const response = await fetch('../Php/get_cursos.php');
        const data = await response.json();
        
        console.log('Resposta da API de cursos:', data);
        
        if (data.success) {
            const options = data.data.cursos.map(curso =>
                `<option value="${curso.id_curso}">${curso.nome_curso}</option>`
            ).join('');
            
            select.innerHTML = '<option value="">Selecione o curso</option>' + options;
            console.log('Cursos carregados com sucesso:', data.data.cursos.length);
        } else {
            console.error('API retornou erro:', data.message);
            select.innerHTML = '<option value="">Erro ao carregar cursos</option>';
        }
    } catch (error) {
        console.error('Erro ao carregar cursos:', error);
        select.innerHTML = '<option value="">Erro ao carregar cursos</option>';
    }
}

async function carregarDepartamentosParaUsuario() {
    const select = document.querySelector('#form-usuario select[name="id_departamento"]');
    if (!select) return;
    
    select.innerHTML = '<option value="">Carregando departamentos...</option>';
    
    try {
        const response = await fetch('../Php/get_departamentos.php');
        const data = await response.json();
        
        if (data.success) {
            select.innerHTML = '<option value="">Selecione o departamento</option>' +
                data.data.departamentos.map(departamento =>
                    `<option value="${departamento.id_departamento}">${departamento.nome_departamento}</option>`
                ).join('');
        }
    } catch (error) {
        console.error('Erro ao carregar departamentos:', error);
        select.innerHTML = '<option value="">Erro ao carregar departamentos</option>';
    }
}

function salvarUsuario() {
    const formData = new FormData(document.getElementById('form-usuario'));
    const idUsuario = formData.get('id_usuario');
    
    const url = idUsuario ? '../Php/editar_usuario_admin.php' : '../Php/cad_usuario_admin.php';

    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(idUsuario ? 'Usuário atualizado com sucesso!' : 'Usuário cadastrado com sucesso!');
            fecharModalUsuario();
            carregarTodosUsuarios();
            carregarEstatisticasAdmin();
        } else {
            alert('Erro: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

function fecharModalUsuario() {
    document.getElementById('modal-usuario').style.display = 'none';
}

// Funções para cursos
function adicionarCurso() {
    document.getElementById('modal-curso-title').textContent = 'Adicionar Curso';
    document.getElementById('form-curso').reset();
    document.querySelector('#form-curso input[name="id_curso"]').value = '';
    carregarPrecosCurso();
    carregarDepartamentosCurso();
    document.getElementById('modal-curso').style.display = 'block';
}

async function editarCurso(idCurso) {
    try {
        // Buscar detalhes do curso
        const response = await fetch(`../Php/get_detalhes_curso.php?id_curso=${idCurso}`);
        const data = await response.json();
        
        if (data.success) {
            const curso = data.data.curso;
            document.getElementById('modal-curso-title').textContent = 'Editar Curso';
            
            // Preencher formulário
            document.querySelector('#form-curso input[name="id_curso"]').value = curso.id_curso;
            document.querySelector('#form-curso input[name="nome_curso"]').value = curso.nome_curso;
            document.querySelector('#form-curso input[name="duracao_anos"]').value = curso.duracao_anos;
            
            // Carregar preços e selecionar o correto
            await carregarPrecosCurso();
            await carregarDepartamentosCurso();
            
            setTimeout(() => {
                document.querySelector('#form-curso select[name="id_preco"]').value = curso.id_preco;
                document.querySelector('#form-curso select[name="id_departamento"]').value = curso.id_departamento;
            }, 100);
            
            document.getElementById('modal-curso').style.display = 'block';
        } else {
            alert('Erro ao carregar dados do curso: ' + data.message);
        }
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    }
}

function excluirCurso(idCurso) {
    if (confirm('Tem certeza que deseja excluir este curso? Esta ação não pode ser desfeita.')) {
        const formData = new FormData();
        formData.append('id_curso', idCurso);

        fetch('../Php/excluir_curso_admin.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Curso excluído com sucesso!');
                carregarCursosAdmin();
                carregarEstatisticasAdmin();
            } else {
                alert('Erro ao excluir curso: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao conectar com o servidor');
        });
    }
}

function carregarPrecosCurso() {
    const select = document.querySelector('#form-curso select[name="id_preco"]');
    if (!select) return;
    
    select.innerHTML = '<option value="">Carregando...</option>';

    fetch('../Php/get_precos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                select.innerHTML = '<option value="">Selecione o preço</option>' +
                    data.data.precos.map(preco =>
                        `<option value="${preco.id_preco}">${preco.descricao} - ${preco.valor} Kz</option>`
                    ).join('');
            }
        })
        .catch(error => {
            console.error('Erro ao carregar preços:', error);
            select.innerHTML = '<option value="">Erro ao carregar preços</option>';
        });
}

function carregarDepartamentosCurso() {
    const select = document.querySelector('#form-curso select[name="id_departamento"]');
    if (!select) return;
    
    select.innerHTML = '<option value="">Carregando...</option>';

    fetch('../Php/get_departamentos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                select.innerHTML = '<option value="">Selecione o departamento</option>' +
                    data.data.departamentos.map(departamento =>
                        `<option value="${departamento.id_departamento}">${departamento.nome_departamento}</option>`
                    ).join('');
            }
        })
        .catch(error => {
            console.error('Erro ao carregar departamentos:', error);
            select.innerHTML = '<option value="">Erro ao carregar departamentos</option>';
        });
}

function salvarCurso() {
    const formData = new FormData(document.getElementById('form-curso'));
    const idCurso = formData.get('id_curso');
    
    const url = idCurso ? '../Php/editar_curso_admin.php' : '../Php/cad_curso_admin.php';

    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(idCurso ? 'Curso atualizado com sucesso!' : 'Curso cadastrado com sucesso!');
            fecharModalCurso();
            carregarCursosAdmin();
            carregarEstatisticasAdmin();
        } else {
            alert('Erro: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

function fecharModalCurso() {
    document.getElementById('modal-curso').style.display = 'none';
}

// Funções para disciplinas
function adicionarDisciplina() {
    document.getElementById('modal-disciplina-title').textContent = 'Adicionar Disciplina';
    document.getElementById('form-disciplina').reset();
    document.querySelector('#form-disciplina input[name="id_disciplina"]').value = '';
    carregarCursosDisciplina();
    document.getElementById('modal-disciplina').style.display = 'block';
}

async function editarDisciplina(idDisciplina) {
    try {
        // Buscar detalhes da disciplina
        const response = await fetch(`../Php/get_detalhes_disciplina.php?id_disciplina=${idDisciplina}`);
        const data = await response.json();
        
        if (data.success) {
            const disciplina = data.data.disciplina;
            document.getElementById('modal-disciplina-title').textContent = 'Editar Disciplina';
            
            // Preencher formulário
            document.querySelector('#form-disciplina input[name="id_disciplina"]').value = disciplina.id_disciplina;
            document.querySelector('#form-disciplina input[name="nome_disciplina"]').value = disciplina.nome_disciplina;
            document.querySelector('#form-disciplina input[name="ano"]').value = disciplina.ano;
            document.querySelector('#form-disciplina input[name="semestre"]').value = disciplina.semestre;
            
            // Carregar cursos e selecionar o correto
            await carregarCursosDisciplina();
            setTimeout(() => {
                document.querySelector('#form-disciplina select[name="id_curso"]').value = disciplina.id_curso;
            }, 100);
            
            document.getElementById('modal-disciplina').style.display = 'block';
        } else {
            alert('Erro ao carregar dados da disciplina: ' + data.message);
        }
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    }
}

function excluirDisciplina(idDisciplina) {
    if (confirm('Tem certeza que deseja excluir esta disciplina? Esta ação não pode ser desfeita.')) {
        const formData = new FormData();
        formData.append('id_disciplina', idDisciplina);

        fetch('../Php/excluir_disciplina_admin.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Disciplina excluída com sucesso!');
                carregarDisciplinasAdmin();
                carregarEstatisticasAdmin();
            } else {
                alert('Erro ao excluir disciplina: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao conectar com o servidor');
        });
    }
}

function carregarCursosDisciplina() {
    const select = document.querySelector('#form-disciplina select[name="id_curso"]');
    if (!select) return;
    
    select.innerHTML = '<option value="">Carregando...</option>';

    fetch('../Php/get_cursos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                select.innerHTML = '<option value="">Selecione o curso</option>' +
                    data.data.cursos.map(curso =>
                        `<option value="${curso.id_curso}">${curso.nome_curso}</option>`
                    ).join('');
                
                // Carregar orientadores após carregar cursos
                carregarOrientadoresDisciplina();
            }
        })
        .catch(error => {
            console.error('Erro ao carregar cursos:', error);
            select.innerHTML = '<option value="">Erro ao carregar cursos</option>';
        });
}

function carregarOrientadoresDisciplina() {
    const select = document.querySelector('#form-disciplina select[name="id_orientador"]');
    if (!select) return;
    
    select.innerHTML = '<option value="">Carregando orientadores...</option>';

    fetch('../Php/get_orientadores_por_curso.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                select.innerHTML = '<option value="">Orientador Responsável (opcional)</option>' +
                    data.data.orientadores.map(orientador =>
                        `<option value="${orientador.id_orientador}">${orientador.nome_completo} - ${orientador.departamento || 'Sem departamento'}</option>`
                    ).join('');
            }
        })
        .catch(error => {
            console.error('Erro ao carregar orientadores:', error);
            select.innerHTML = '<option value="">Erro ao carregar orientadores</option>';
        });
}

function salvarDisciplina() {
    const formData = new FormData(document.getElementById('form-disciplina'));
    const idDisciplina = formData.get('id_disciplina');
    
    const url = idDisciplina ? '../Php/editar_disciplina_admin.php' : '../Php/cad_disciplina_admin.php';

    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(idDisciplina ? 'Disciplina atualizada com sucesso!' : 'Disciplina cadastrada com sucesso!');
            fecharModalDisciplina();
            carregarDisciplinasAdmin();
            carregarEstatisticasAdmin();
        } else {
            alert('Erro: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

function fecharModalDisciplina() {
    document.getElementById('modal-disciplina').style.display = 'none';
}

// Função utilitária para formatar data
function formatarData(dataString) {
    if (!dataString) return '-';
    const data = new Date(dataString);
    return data.toLocaleDateString('pt-BR');
}

// Fechar modal ao clicar fora
window.onclick = function(event) {
    const modals = ['modal-editar', 'modal-usuario', 'modal-curso', 'modal-disciplina', 'modal-gestor'];
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    });
}

// ============================================
// FUNÇÕES PARA GESTÃO DE GESTORES DE DEPARTAMENTO
// ============================================

// Carregar departamentos com gestores
function carregarDepartamentosComGestores() {
    const container = document.getElementById('lista-departamentos');
    container.innerHTML = '<div class="loading">Carregando departamentos...</div>';

    fetch('../Php/get_departamentos_com_gestores.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.departamentos.length > 0) {
                container.innerHTML = data.data.departamentos.map(dept => `
                    <div class="department-card">
                        <div class="department-info">
                            <h4>${dept.nome_departamento}</h4>
                            <div class="department-stats">
                                <span class="stat-item">
                                    <strong>Cursos:</strong> ${dept.total_cursos || 0}
                                </span>
                                <span class="stat-item">
                                    <strong>Orientadores:</strong> ${dept.total_orientadores || 0}
                                </span>
                                <span class="stat-item">
                                    <strong>Estudantes:</strong> ${dept.total_estudantes || 0}
                                </span>
                            </div>
                            <div class="gestor-info">
                                <strong>Gestor:</strong> 
                                ${dept.nome_gestor ? 
                                    `<span class="gestor-nome">${dept.nome_gestor}</span>
                                     <span class="gestor-especialidade">${dept.especialidade}</span>
                                     <span class="gestor-telefone">${dept.telefone_gestor || 'Sem telefone'}</span>` 
                                    : '<span class="sem-gestor">Sem gestor definido</span>'
                                }
                            </div>
                        </div>
                        <div class="btn-actions">
                            <button class="btn-edit-gestor" onclick="definirGestor(${dept.id_departamento}, '${dept.nome_departamento}', ${dept.id_gestor || 'null'})">
                                ${dept.id_gestor ? 'Alterar Gestor' : 'Definir Gestor'}
                            </button>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhum departamento encontrado.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar departamentos:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar departamentos.</p></div>';
        });
}

// Abrir modal para definir gestor
async function definirGestor(idDepartamento, nomeDepartamento, idGestorAtual) {
    try {
        // Atualizar informações do modal
        document.getElementById('info-departamento-nome').textContent = nomeDepartamento;
        document.getElementById('modal-gestor-title').textContent = `Definir Gestor - ${nomeDepartamento}`;
        
        // Mostrar/ocultar botão de remover gestor
        const btnRemover = document.getElementById('btn-remover-gestor');
        if (idGestorAtual && idGestorAtual !== 'null') {
            btnRemover.style.display = 'block';
            btnRemover.setAttribute('data-id-departamento', idDepartamento);
        } else {
            btnRemover.style.display = 'none';
        }
        
        // Carregar orientadores do departamento
        const response = await fetch('../Php/get_departamentos_com_gestores.php');
        const data = await response.json();
        
        if (data.success) {
            const orientadores = data.data.orientadores_por_departamento[nomeDepartamento] || [];
            const container = document.getElementById('lista-orientadores-departamento');
            
            if (orientadores.length > 0) {
                container.innerHTML = orientadores.map(orientador => `
                    <div class="orientador-item ${orientador.e_gestor ? 'gestor-atual' : ''}" 
                         onclick="selecionarOrientador(${orientador.id_orientador}, '${orientador.nome_Completo}', ${idDepartamento})">
                        <div class="orientador-info">
                            <h5>${orientador.nome_Completo}</h5>
                            <p><strong>Especialidade:</strong> ${orientador.especialidade}</p>
                            <p><strong>Telefone:</strong> ${orientador.numero_telemovel || 'Não informado'}</p>
                            ${orientador.e_gestor ? '<span class="badge-gestor">Gestor Atual</span>' : ''}
                        </div>
                        <div class="orientador-action">
                            <button class="btn-select-gestor" onclick="event.stopPropagation(); selecionarOrientador(${orientador.id_orientador}, '${orientador.nome_Completo}', ${idDepartamento})">
                                Selecionar como Gestor
                            </button>
                        </div>
                    </div>
                `).join('');
                
                // Atualizar info do gestor atual
                const gestorAtual = orientadores.find(o => o.e_gestor);
                document.getElementById('info-gestor-atual').textContent = 
                    gestorAtual ? gestorAtual.nome_Completo : 'Sem gestor';
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhum orientador neste departamento.</p></div>';
                document.getElementById('info-gestor-atual').textContent = 'Sem gestor';
            }
        }
        
        // Armazenar dados do departamento para uso posterior
        document.getElementById('modal-gestor').setAttribute('data-id-departamento', idDepartamento);
        document.getElementById('modal-gestor').setAttribute('data-nome-departamento', nomeDepartamento);
        
        // Mostrar modal
        document.getElementById('modal-gestor').style.display = 'block';
        
    } catch (error) {
        console.error('Erro ao carregar orientadores:', error);
        alert('Erro ao carregar orientadores do departamento.');
    }
}

// Selecionar orientador como gestor
function selecionarOrientador(idOrientador, nomeOrientador, idDepartamento) {
    if (confirm(`Deseja definir ${nomeOrientador} como gestor deste departamento?`)) {
        definirGestorDepartamento(idDepartamento, idOrientador);
    }
}

// Definir gestor do departamento via API
function definirGestorDepartamento(idDepartamento, idOrientador) {
    const data = {
        id_departamento: idDepartamento,
        id_orientador: idOrientador
    };
    
    fetch('../Php/definir_gestor_departamento.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            fecharModalGestor();
            carregarDepartamentosComGestores();
            carregarEstatisticasAdmin(); // Atualizar estatísticas
        } else {
            alert('Erro: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Remover gestor do departamento
function removerGestor() {
    const btnRemover = document.getElementById('btn-remover-gestor');
    const idDepartamento = btnRemover.getAttribute('data-id-departamento');
    const nomeDepartamento = document.getElementById('info-departamento-nome').textContent;
    
    if (confirm(`Deseja remover o gestor atual do departamento ${nomeDepartamento}?`)) {
        const data = {
            id_departamento: idDepartamento,
            id_orientador: null
        };
        
        fetch('../Php/definir_gestor_departamento.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                fecharModalGestor();
                carregarDepartamentosComGestores();
                carregarEstatisticasAdmin(); // Atualizar estatísticas
            } else {
                alert('Erro: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao conectar com o servidor');
        });
    }
}

// Fechar modal de gestor
function fecharModalGestor() {
    document.getElementById('modal-gestor').style.display = 'none';
    // Limpar dados
    document.getElementById('lista-orientadores-departamento').innerHTML = '<div class="empty-state"><p>Carregando orientadores...</p></div>';
    document.getElementById('info-departamento-nome').textContent = '';
    document.getElementById('info-gestor-atual').textContent = 'Sem gestor';
}

// Atualizar a função carregarDadosAdmin para incluir departamentos
function carregarDadosAdmin() {
    fetch('../Php/get_dados_admin.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                preencherDadosAdmin(data.data.admin);
                carregarEstatisticasAdmin();
                carregarTodosUsuarios();
                carregarCursosAdmin();
                carregarDisciplinasAdmin();
                carregarDepartamentosComGestores(); // Adicionado
                carregarDadosParaNotas(); // Adicionado para carregar dados de notas
            } else {
                alert('Erro ao carregar dados: ' + data.message);
                window.location.href = '../Html/Login.html';
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao conectar com o servidor');
        });
}

// ============================================
// FUNÇÕES PARA ATRIBUIÇÃO DE NOTAS
// ============================================

// Carregar dados para atribuição de notas
function carregarDadosParaNotas() {
    fetch('../Php/get_estudantes_disciplinas_notas.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.dadosNotas = data.data; // Armazenar dados globalmente
                preencherSelectDisciplinas(data.data.disciplinas);
                preencherSelectEstudantes(data.data.estudantes);
            } else {
                console.error('Erro ao carregar dados para notas:', data.message);
            }
        })
        .catch(error => {
            console.error('Erro ao carregar dados para notas:', error);
        });
}

// Preencher select de disciplinas
function preencherSelectDisciplinas(disciplinas) {
    const select = document.getElementById('select-disciplina-nota');
    if (!select) return;
    
    select.innerHTML = '<option value="">Selecione uma disciplina</option>' +
        disciplinas.map(disciplina => `
            <option value="${disciplina.id_disciplina}">
                ${disciplina.nome_disciplina} (${disciplina.nome_curso} - ${disciplina.ano}º ano)
                ${disciplina.nome_orientador ? ` - Resp: ${disciplina.nome_orientador}` : ''}
            </option>
        `).join('');
}

// Preencher select de estudantes
function preencherSelectEstudantes(estudantes) {
    const select = document.getElementById('select-estudante-nota');
    if (!select) return;
    
    select.innerHTML = '<option value="">Selecione um estudante</option>' +
        estudantes.map(estudante => `
            <option value="${estudante.id_estudante}">
                ${estudante.nome_completo} (${estudante.nome_curso} - ${estudante.ano_current}º ano)
            </option>
        `).join('');
}

// Carregar estudantes quando uma disciplina é selecionada
function carregarEstudantesParaNotas() {
    const idDisciplina = document.getElementById('select-disciplina-nota').value;
    const container = document.getElementById('lista-notas-disciplina');
    
    if (!idDisciplina) {
        container.innerHTML = '<div class="empty-state"><p>Selecione uma disciplina para ver as notas atribuídas</p></div>';
        return;
    }
    
    // Encontrar a disciplina selecionada
    const disciplina = window.dadosNotas?.disciplinas?.find(d => d.id_disciplina == idDisciplina);
    if (!disciplina) return;
    
    // Filtrar estudantes do mesmo curso da disciplina
    const estudantesDisciplina = window.dadosNotas?.estudantes?.filter(e => {
        // Aqui você pode adicionar lógica mais complexa se necessário
        // Por enquanto, mostra todos os estudantes
        return true;
    }) || [];
    
    // Mostrar notas existentes para esta disciplina
    mostrarNotasDisciplina(idDisciplina, estudantesDisciplina);
}

// Mostrar notas de uma disciplina
function mostrarNotasDisciplina(idDisciplina, estudantes) {
    const container = document.getElementById('lista-notas-disciplina');
    const disciplina = window.dadosNotas?.disciplinas?.find(d => d.id_disciplina == idDisciplina);
    
    if (!disciplina || !estudantes.length) {
        container.innerHTML = '<div class="empty-state"><p>Nenhum estudante encontrado para esta disciplina</p></div>';
        return;
    }
    
    let html = `
        <div class="grades-header">
            <h3>${disciplina.nome_disciplina}</h3>
            <p>Curso: ${disciplina.nome_curso} | Ano: ${disciplina.ano}º | Semestre: ${disciplina.semestre}</p>
            ${disciplina.nome_orientador ? `<p>Responsável: ${disciplina.nome_orientador}</p>` : ''}
        </div>
        <div class="grades-table">
            <table>
                <thead>
                    <tr>
                        <th>Estudante</th>
                        <th>Curso</th>
                        <th>Nota 1</th>
                        <th>Nota 2</th>
                        <th>Nota 3</th>
                        <th>Nota Final</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    estudantes.forEach(estudante => {
        const key = `${estudante.id_estudante}_${idDisciplina}`;
        const nota = window.dadosNotas?.notas_por_estudante_disciplina?.[key];
        
        html += `
            <tr>
                <td>${estudante.nome_completo}</td>
                <td>${estudante.nome_curso}</td>
                <td>${nota?.nota1 || '-'}</td>
                <td>${nota?.nota2 || '-'}</td>
                <td>${nota?.nota3 || '-'}</td>
                <td><strong>${nota?.nota_final || '-'}</strong></td>
                <td>
                    <button class="btn-edit" onclick="editarNotasEstudante(${estudante.id_estudante}, ${idDisciplina})">
                        ${nota ? 'Editar' : 'Atribuir'}
                    </button>
                </td>
            </tr>
        `;
    });
    
    html += `
                </tbody>
            </table>
        </div>
    `;
    
    container.innerHTML = html;
}

// Carregar notas de um estudante específico
function carregarNotasEstudante() {
    const idEstudante = document.getElementById('select-estudante-nota').value;
    const idDisciplina = document.getElementById('select-disciplina-nota').value;
    
    if (!idEstudante || !idDisciplina) {
        document.getElementById('form-notas-container').style.display = 'none';
        return;
    }
    
    // Preencher campos ocultos
    document.getElementById('nota-id-estudante').value = idEstudante;
    document.getElementById('nota-id-disciplina').value = idDisciplina;
    
    // Encontrar estudante e disciplina
    const estudante = window.dadosNotas?.estudantes?.find(e => e.id_estudante == idEstudante);
    const disciplina = window.dadosNotas?.disciplinas?.find(d => d.id_disciplina == idDisciplina);
    
    if (estudante && disciplina) {
        // Verificar se já existe nota
        const key = `${idEstudante}_${idDisciplina}`;
        const nota = window.dadosNotas?.notas_por_estudante_disciplina?.[key];
        
        // Preencher formulário
        document.getElementById('nota1').value = nota?.nota1 || '';
        document.getElementById('nota2').value = nota?.nota2 || '';
        document.getElementById('nota3').value = nota?.nota3 || '';
        
        // Calcular nota final
        calcularNotaFinal();
        
        // Mostrar formulário
        document.getElementById('form-notas-container').style.display = 'block';
        
        // Adicionar título informativo
        const formTitle = document.querySelector('#form-notas-container h3');
        if (formTitle) {
            formTitle.textContent = `Atribuir Notas - ${estudante.nome_completo} em ${disciplina.nome_disciplina}`;
        }
    }
}

// Editar notas de um estudante (da tabela)
function editarNotasEstudante(idEstudante, idDisciplina) {
    // Selecionar a disciplina e estudante nos selects
    document.getElementById('select-disciplina-nota').value = idDisciplina;
    document.getElementById('select-estudante-nota').value = idEstudante;
    
    // Carregar as notas
    carregarNotasEstudante();
    
    // Rolar até o formulário
    document.getElementById('form-notas-container').scrollIntoView({ behavior: 'smooth' });
}

// Calcular nota final em tempo real
function calcularNotaFinal() {
    const nota1 = parseFloat(document.getElementById('nota1').value) || 0;
    const nota2 = parseFloat(document.getElementById('nota2').value) || 0;
    const nota3 = parseFloat(document.getElementById('nota3').value) || 0;
    
    let notaFinal = 0;
    let contador = 0;
    
    if (!isNaN(nota1) && nota1 > 0) {
        notaFinal += nota1;
        contador++;
    }
    if (!isNaN(nota2) && nota2 > 0) {
        notaFinal += nota2;
        contador++;
    }
    if (!isNaN(nota3) && nota3 > 0) {
        notaFinal += nota3;
        contador++;
    }
    
    if (contador > 0) {
        notaFinal = notaFinal / contador;
        document.getElementById('nota-final-calculada').textContent = notaFinal.toFixed(2);
    } else {
        document.getElementById('nota-final-calculada').textContent = '0.00';
    }
}

// Configurar evento do formulário de notas
document.addEventListener('DOMContentLoaded', function() {
    const formNotas = document.getElementById('form-notas');
    if (formNotas) {
        formNotas.addEventListener('submit', function(e) {
            e.preventDefault();
            salvarNotas();
        });
    }
});

// Salvar notas
function salvarNotas() {
    const formData = new FormData(document.getElementById('form-notas'));
    
    // Validar pelo menos uma nota
    const nota1 = formData.get('nota1');
    const nota2 = formData.get('nota2');
    const nota3 = formData.get('nota3');
    
    if (!nota1 && !nota2 && !nota3) {
        alert('Por favor, preencha pelo menos uma nota');
        return;
    }
    
    fetch('../Php/atribuir_nota.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            // Recarregar dados
            carregarDadosParaNotas();
            // Atualizar tabela de notas
            const idDisciplina = document.getElementById('select-disciplina-nota').value;
            if (idDisciplina) {
                carregarEstudantesParaNotas();
            }
        } else {
            alert('Erro: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}
