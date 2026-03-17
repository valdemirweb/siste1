<?php
session_start();
/** LIVE TV EXPERT - Versão 100.0 
 * Dashboard Supremo - Privado para Valdemir
 */

// Credenciais Supremas definidas pelo Instrutor
$supremo_email = "valdemirtavares2@gmail.com";
$supremo_pass  = "admin102030#";

if (isset($_POST['login_supremo'])) {
    if ($_POST['email'] === $supremo_email && $_POST['pass'] === $supremo_pass) {
        $_SESSION['supremo_auth'] = true;
    } else {
        $erro = "Acesso Negado. Credenciais Inválidas.";
    }
}

if (!isset($_SESSION['supremo_auth'])): ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Acesso Supremo</title>
    <style>
        body { background: #050608; color: #fff; font-family: sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .login-box { background: #0d1117; padding: 40px; border-radius: 20px; border: 1px solid #1f2937; text-align: center; width: 320px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border-radius: 10px; border: 1px solid #30363d; background: #010409; color: #fff; box-sizing: border-box; }
        button { width: 100%; padding: 12px; border-radius: 10px; border: none; background: #3d5afe; color: #fff; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <form class="login-box" method="POST">
        <h2 style="color:#3d5afe">SUPREMO ADMIN</h2>
        <?php if(isset($erro)) echo "<p style='color:red; font-size:12px;'>$erro</p>"; ?>
        <input type="email" name="email" placeholder="E-mail Supremo" required>
        <input type="password" name="pass" placeholder="Senha Mestra" required>
        <button type="submit" name="login_supremo">ACESSAR DASHBOARD</button>
    </form>
</body>
</html>
<?php exit(); endif; 

$arquivo = 'usuarios.json';
$usuarios = file_exists($arquivo) ? json_decode(file_get_contents($arquivo), true) : [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Supremo | YouCine</title>
    <style>
        body { background: #050608; color: #e6edf3; font-family: sans-serif; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #30363d; padding-bottom: 20px; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; background: #0d1117; border-radius: 15px; overflow: hidden; border: 1px solid #30363d; }
        th, td { padding: 18px; text-align: left; border-bottom: 1px solid #30363d; }
        th { background: #161b22; color: #3d5afe; font-size: 12px; text-transform: uppercase; }
        tr:hover { background: #1c2128; }
        .status { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .ativo { background: rgba(46, 160, 67, 0.15); color: #3fb950; }
        .pendente { background: rgba(210, 153, 34, 0.15); color: #d29922; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Lista de Usuários Cadastrados</h1>
        <a href="?logout=1" style="color:#8b949e; text-decoration:none;">Sair do Painel</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Data Cadastro</th>
                <th>Nome do Cliente</th>
                <th>E-mail</th>
                <th>Senha</th>
                <th>Status do Acesso</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($usuarios as $u): ?>
            <tr>
                <td><?= $u['data'] ?></td>
                <td><?= $u['nome'] ?></td>
                <td><?= $u['email'] ?></td>
                <td><code><?= $u['senha'] ?></code></td>
                <td><span class="status <?= strtolower($u['status']) ?>"><?= $u['status'] ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
<?php if(isset($_GET['logout'])){ session_destroy(); header("Location: admin.php"); } ?>