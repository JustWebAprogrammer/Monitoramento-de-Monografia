<?php
require_once 'config.php';

// Destruir sessão
session_unset();
session_destroy();

// Redirecionar para página de login
header('Location: ../Html/Login.html');
exit();
?>
