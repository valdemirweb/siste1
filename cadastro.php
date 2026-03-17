<?php
/** * LIVE TV EXPERT - Versão 99.0 
 * Cadastro Premium com Inputs Reativos e Design Glassmorphism
 */
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta | YouCine Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { 
            --bg: #08090b; 
            --accent: #3d5afe; 
            --card: rgba(20, 22, 28, 0.9); 
            --input-bg: rgba(255, 255, 255, 0.03);
            --input-border: rgba(255, 255, 255, 0.08);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            background: var(--bg); 
            color: #fff; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            /* Gradiente sutil de profundidade */
            background-image: 
                radial-gradient(circle at 90% 10%, rgba(61, 90, 254, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 10% 90%, rgba(61, 90, 254, 0.05) 0%, transparent 40%);
        }

        .container { width: 100%; max-width: 440px; padding: 20px; animation: scaleIn 0.5s ease; }

        .glass-card { 
            background: var(--card); 
            backdrop-filter: blur(25px); 
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1); 
            border-radius: 35px; 
            padding: 45px; 
            box-shadow: 0 40px 100px rgba(0,0,0,0.7);
        }

        .header { text-align: center; margin-bottom: 35px; }
        .logo { font-size: 24px; font-weight: 800; color: var(--accent); letter-spacing: -1px; text-transform: uppercase; }
        .subtitle { font-size: 14px; color: #777; margin-top: 5px; font-weight: 500; }

        /* INPUTS ELEGANTES */
        .form-group { margin-bottom: 22px; position: relative; }
        
        label { 
            display: block; 
            font-size: 11px; 
            font-weight: 700; 
            color: #555; 
            text-transform: uppercase; 
            letter-spacing: 1.2px; 
            margin-bottom: 10px; 
            margin-left: 5px;
        }

        .input-wrapper { position: relative; }

        .input-wrapper i { 
            position: absolute; 
            left: 18px; 
            top: 50%; 
            transform: translateY(-50%); 
            color: #444; 
            transition: 0.3s; 
            font-size: 16px;
        }

        input { 
            width: 100%; 
            background: var(--input-bg); 
            border: 1.5px solid var(--input-border);
            padding: 16px 20px 16px 52px; 
            border-radius: 18px; 
            color: #fff; 
            font-size: 15px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        input::placeholder { color: #444; }

        /* Efeito de Foco Neon Suave */
        input:focus { 
            outline: none; 
            border-color: var(--accent); 
            background: rgba(61, 90, 254, 0.02);
            box-shadow: 0 0 20px rgba(61, 90, 254, 0.15);
        }

        input:focus + i { color: var(--accent); text-shadow: 0 0 10px rgba(61, 90, 254, 0.5); }
        
        input:hover { background: rgba(255,255,255,0.06); }

        .btn { 
            width: 100%; 
            padding: 18px; 
            border-radius: 18px; 
            border: none; 
            background: var(--accent);
            color: #fff; 
            font-weight: 800; 
            font-size: 16px; 
            cursor: pointer; 
            transition: 0.4s;
            margin-top: 15px; 
            box-shadow: 0 15px 30px rgba(61, 90, 254, 0.3);
        }

        .btn:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 20px 40px rgba(61, 90, 254, 0.4); 
            filter: brightness(1.2); 
        }

        .footer { margin-top: 30px; text-align: center; font-size: 14px; color: #555; }
        .footer a { color: var(--accent); text-decoration: none; font-weight: 700; transition: 0.3s; }
        .footer a:hover { opacity: 0.8; }

        @keyframes scaleIn { 
            from { opacity: 0; transform: scale(0.95); } 
            to { opacity: 1; transform: scale(1); } 
        }

        /* Responsividade para Mobile */
        @media (max-width: 480px) {
            .glass-card { padding: 30px 20px; border-radius: 25px; }
            .logo { font-size: 20px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="glass-card">
            <div class="header">
                <span class="logo">YouCine Premium</span>
                <p class="subtitle">Crie sua conta em poucos segundos</p>
            </div>

            <form action="envia_verificacao.php" method="POST">
                <div class="form-group">
                    <label>Nome Completo</label>
                    <div class="input-wrapper">
                        <input type="text" name="nome" placeholder="Digite seu nome" required>
                        <i class="fa-solid fa-user"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label>E-mail Principal</label>
                    <div class="input-wrapper">
                        <input type="email" name="email" placeholder="seu@email.com" required>
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label>Senha de Acesso</label>
                    <div class="input-wrapper">
                        <input type="password" name="senha" placeholder="Mínimo 6 caracteres" required>
                        <i class="fa-solid fa-lock"></i>
                    </div>
                </div>

                <button type="submit" class="btn">Cadastrar Agora</button>
            </form>

            <div class="footer">
                Já possui uma conta? <a href="login.php">Fazer Login</a>
            </div>
        </div>
    </div>
</body>
</html>