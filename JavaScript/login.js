// Login - JavaScript

document.addEventListener('DOMContentLoaded', function() {
    configurarFormularioLogin();
});

function configurarFormularioLogin() {
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            fazerLogin();
        });
    }
}

function fazerLogin() {
    const formData = new FormData(document.querySelector('form'));

    fetch('../Php/login.php', {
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
