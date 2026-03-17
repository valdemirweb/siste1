<?php
session_start();
$token = $_GET['token'] ?? '';
$arquivo = 'usuarios.json';

if ($token && file_exists($arquivo)) {
    $usuarios = json_decode(file_get_contents($arquivo), true);
    
    if (isset($usuarios[$token])) {
        // Validação de tempo (opcional, já que é teste)
        $_SESSION['usuario_logado'] = true;
        $usuarios[$token]['status'] = 'Ativo';
        file_put_contents($arquivo, json_encode($usuarios, JSON_PRETTY_PRINT));
        
        header("Location: index.php");
        exit();
    }
}
echo "Token inválido!";