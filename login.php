<?php
/** * LIVE TV EXPERT - Versão 98.0 
 * Inputs Elegantes com Foco Dinâmico e Ícones
 */
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | YouCine Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --bg: #08090b; --accent: #3d5afe; --card: rgba(20, 22, 28, 0.85); --input-focus: rgba(61, 90, 254, 0.2); }
        body { 
            background: var(--bg); color: #fff; font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0; height: 100vh; display: flex; align-items: center; justify-content: center;
            background-image: radial-gradient(circle at 10% 20%, rgba(61, 90, 254, 0.12) 0%, transparent 50%);
        }
        .glass-card { 
            background: var(--card); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 32px; padding: 45px; width: 100%; max-width: 420px; box-shadow: 0 40px 80px rgba(0,0,0,0.6);
        }
        .logo { font-size: 28px; font-weight: 800; color: var(--accent); letter-spacing: -1px; margin-bottom: 35px; display: block; text-align: center; }
        
        /* ESTILO DOS INPUTS ELEGANTES */
        .form-group { margin-bottom: 22px; position: relative; }
        .form-group i { position: absolute; left: 18px; top: 45px; color: #555; transition: 0.3s; }
        
        label { font-size: 11px; font-weight: 700; color: #666; text-transform: uppercase; letter-spacing: 1px; margin-left: 5px; }
        
        input { 
            width: 100%; background: rgba(255,255,255,0.03); border: 1.5px solid rgba(255,255,255,0.08);
            padding: 16px 16px 16px 48px; border-radius: 16px; color: #fff; font-size: 15px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); margin-top: 8px; box-sizing: border-box;
        }

        /* Efeito de Foco Profissional */
        input:focus { 
            outline: none; border-color: var(--accent); background: rgba(61, 90, 254, 0.03);
            box-shadow: 0 0 0 4px var(--input-focus);
        }
        
        input:focus + i { color: var(--accent); }
        input:hover { background: rgba(255,255,255,0.06); }

        .btn { 
            width: 100%; padding: 18px; border-radius: 16px; border: none; background: var(--accent);
            color: #fff; font-weight: 800; font-size: 16px; cursor: pointer; transition: 0.4s;
            margin-top: 15px; box-shadow: 0 12px 24px rgba(61, 90, 254, 0.3);
        }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(61, 90, 254, 0.4); filter: brightness(1.2); }
        
        .footer { margin-top: 30px; text-align: center; font-size: 14px; color: #666; }
        .footer a { color: var(--accent); text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>
    <div class="glass-card">
        <span class="logo">YOUCINE TV</span>
        <form action="processa_login.php" method="POST">
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" placeholder="Seu e-mail" required>
                <i class="fa-solid fa-envelope"></i>
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" placeholder="Sua senha" required>
                <i class="fa-solid fa-lock"></i>
            </div>
            <button type="submit" class="btn">Entrar na Plataforma</button>
        </form>
        <div class="footer">
            Ainda não tem conta? <a href="cadastro.php">Criar agora</a>
        </div>
    </div>
</body>
</html>