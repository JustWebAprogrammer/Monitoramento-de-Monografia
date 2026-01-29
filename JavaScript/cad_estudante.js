// Cadastro de Estudante - JavaScript

document.addEventListener('DOMContentLoaded', function() {
    carregarCursos();
    configurarFormularioCadastro();
});

function configurarFormularioCadastro() {
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            cadastrarEstudante();
        });
    }
}

function cadastrarEstudante() {
    const formData = new FormData(document.querySelector('form'));

    fetch('../Php/cad_estudante.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            if (data.data && data.data.redirect) {
                window.location.href = data.data.redirect;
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

// Carregar cursos dinamicamente
function carregarCursos() {
    fetch('../Php/get_cursos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                popularSelectCursos(data.data.cursos);
            } else {
                console.error('Erro ao carregar cursos:', data.message);
            }
        })
        .catch(error => {
            console.error('Erro na requisição:', error);
        });
}

// Popular o select de cursos
function popularSelectCursos(cursos) {
    const select = document.querySelector('select[name="id_curso"]');

    cursos.forEach(curso => {
        const option = document.createElement('option');
        option.value = curso.id_curso;
        option.textContent = curso.nome_curso;
        select.appendChild(option);
    });
}
