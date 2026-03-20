<?php
session_start();

// Usuários fixos
$users = [
    "admin" => password_hash("1234", PASSWORD_DEFAULT),
    "bruno" => password_hash("1234", PASSWORD_DEFAULT)
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = $_POST["user"] ?? '';
    $pass = $_POST["pass"] ?? '';

    // 📌 PEGAR IP
    $ip = $_SERVER['REMOTE_ADDR'];

    // 📌 DATA E HORA
    date_default_timezone_set('America/Sao_Paulo');
    $data = date("d/m/Y H:i:s");

    if (isset($users[$user]) && password_verify($pass, $users[$user])) {

        $_SESSION["auth"] = true;
        $_SESSION["user"] = $user;

        // ✅ LOG DE SUCESSO
        $log = "[$data] LOGIN: $user | IP: $ip" . PHP_EOL;
        file_put_contents("logs.txt", $log, FILE_APPEND);

        header("Location: index.php");
        exit;

    } else {
        $erro = "Usuário ou senha inválidos";

        // ❌ LOG DE ERRO
        $log = "[$data] ERRO LOGIN: $user | IP: $ip" . PHP_EOL;
        file_put_contents("logs.txt", $log, FILE_APPEND);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Courier New", monospace;
        }

        body {
            background: black;
            overflow: hidden;
        }

        /* MATRIX */
        canvas {
            position: absolute;
            top: 0;
            left: 0;
        }

        /* CONTAINER */
        .container {
            position: relative;
            z-index: 2;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* BOX */
        .box {
            width: 320px;
            padding: 30px;
            border-radius: 15px;
            background: rgba(0, 0, 0, 0.75);
            border: 1px solid #00ffcc;
            box-shadow: 0 0 30px #00ffcc55;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        /* GLITCH */
        .glitch {
            font-size: 24px;
            color: #00ffcc;
            position: relative;
            margin-bottom: 20px;
            animation: glitch 1s infinite;
        }

        @keyframes glitch {
            0% {
                transform: translate(0);
            }

            20% {
                transform: translate(-2px, 2px);
            }

            40% {
                transform: translate(-2px, -2px);
            }

            60% {
                transform: translate(2px, 2px);
            }

            80% {
                transform: translate(2px, -2px);
            }

            100% {
                transform: translate(0);
            }
        }

        /* INPUT */
        .input-group {
            position: relative;
            margin: 15px 0;
        }

        input {
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 1px solid #00ffcc55;
            color: #00ffcc;
            outline: none;
            border-radius: 5px;
        }

        input:focus {
            border-color: #00ffcc;
            box-shadow: 0 0 10px #00ffcc;
        }

        /* BOTÃO */
        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: transparent;
            border: 1px solid #00ffcc;
            color: #00ffcc;
            cursor: pointer;
            border-radius: 5px;
            transition: 0.3s;
        }

        button:hover {
            background: #00ffcc;
            color: black;
            box-shadow: 0 0 15px #00ffcc;
        }

        /* ERRO */
        .error {
            color: #ff4d4d;
            margin-top: 10px;
            font-size: 13px;
            text-shadow: 0 0 5px red;
        }
    </style>
</head>

<body>

    <canvas id="matrix"></canvas>

    <div class="container">
        <form method="POST" class="box">
            <div class="glitch">SYSTEM LOGIN</div>

            <div class="input-group">
                <input type="text" name="user" placeholder="Usuário" required>
            </div>

            <div class="input-group">
                <input type="password" name="pass" placeholder="Senha" required>
            </div>

            <button type="submit">Entrar</button>

            <?php if (!empty($erro)) echo "<div class='error'>$erro</div>"; ?>
        </form>
    </div>

    <script>
        // MATRIX EFFECT
        const canvas = document.getElementById("matrix");
        const ctx = canvas.getContext("2d");

        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        const letters = "01ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        const fontSize = 14;
        const columns = canvas.width / fontSize;

        const drops = Array(Math.floor(columns)).fill(1);

        function draw() {
            ctx.fillStyle = "rgba(0,0,0,0.05)";
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            ctx.fillStyle = "#00ffcc";
            ctx.font = fontSize + "px monospace";

            drops.forEach((y, i) => {
                const text = letters[Math.floor(Math.random() * letters.length)];
                ctx.fillText(text, i * fontSize, y * fontSize);

                if (y * fontSize > canvas.height && Math.random() > 0.975) {
                    drops[i] = 0;
                }

                drops[i]++;
            });
        }

        setInterval(draw, 35);

        window.addEventListener("resize", () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });
    </script>

</body>

</html>