<?php
session_start();
/** LIVE TV EXPERT - Versão 96.0 */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $arquivo = 'usuarios.json';

    if (file_exists($arquivo)) {
        $usuarios = json_decode(file_get_contents($arquivo), true);
        foreach ($usuarios as $u) {
            if ($u['email'] === $email && $u['senha'] === $senha) {
                if ($u['status'] === 'Ativo') {
                    $_SESSION['usuario_logado'] = true;
                    header("Location: index.php");
                    exit();
                } else {
                    echo "<script>alert('Ative sua conta pelo link gerado no cadastro!'); window.location.href='login.php';</script>";
                    exit();
                }
            }
        }
    }
    echo "<script>alert('Dados inválidos!'); window.location.href='login.php';</script>";
}