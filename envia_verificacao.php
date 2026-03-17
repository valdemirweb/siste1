<?php
session_start();
/** LIVE TV EXPERT - Versão 100.0 */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome']; $email = $_POST['email']; $senha = $_POST['senha'];
    $token = bin2hex(random_bytes(16));
    
    $novoUsuario = [
        'nome' => $nome, 'email' => $email, 'senha' => $senha,
        'data' => date("d/m/Y H:i:s"), 'status' => 'Pendente', 'token' => $token
    ];
    
    $arquivo = 'usuarios.json';
    $usuarios = file_exists($arquivo) ? json_decode(file_get_contents($arquivo), true) : [];
    $usuarios[$token] = $novoUsuario;
    file_put_contents($arquivo, json_encode($usuarios, JSON_PRETTY_PRINT));
    
    $link = "https://tv.streamaovivo.shop/siste1/valida_email.php?token=" . $token;

    echo "
    <body style='background:#08090b; color:#fff; font-family:sans-serif; display:flex; align-items:center; justify-content:center; height:100vh; margin:0;'>
        <div style='background:#111418; padding:50px; border-radius:30px; border:1px solid #3d5afe; text-align:center; max-width:500px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);'>
            <h2 style='color:#3d5afe; font-size:28px; margin-bottom:10px;'>Cadastro Registrado!</h2>
            <p style='color:#888; margin-bottom:30px;'>Como estamos em fase de teste, valide seu acesso pelo link exclusivo abaixo:</p>
            <div style='background:rgba(255,255,255,0.03); padding:20px; border-radius:15px; border:1px dashed #333; margin-bottom:30px;'>
                <a href='$link' style='color:#3d5afe; text-decoration:none; font-size:13px; word-break:break-all;'>$link</a>
            </div>
            <a href='login.php' style='color:#555; text-decoration:none; font-size:14px;'>Voltar ao Início</a>
        </div>
    </body>";
}