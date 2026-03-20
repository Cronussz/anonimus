<?php
session_start();

if (!isset($_SESSION["auth"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anonimo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Courier New", monospace;
        }

        body {
            min-height: 100vh;
            background: black;
            overflow: hidden;
        }

        /* CANVAS */
        canvas {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 0;
        }

        /* OVERLAY */
        .overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1;
        }

        /* BOTÃO SAIR */
        .logout {
            position: fixed;
            top: 15px;
            right: 15px;
            z-index: 3;
            padding: 8px 15px;
            border: 1px solid #00ffcc;
            background: transparent;
            color: #00ffcc;
            border-radius: 5px;
            cursor: pointer;
        }

        .logout:hover {
            background: #00ffcc;
            color: black;
        }

        /* CONTAINER */
        .container {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 20px;
            padding: 20px;
        }

        /* CARD */
        .card {
            width: 260px;
            height: 300px;
            background: rgba(0, 0, 0, 0.75);
            border: 1px solid #00ffcc;
            border-radius: 15px;
            padding: 20px;
            color: #00ffcc;
            text-align: center;
            box-shadow: 0 0 20px #00ffcc33;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: 0 0 25px #00ffcc;
        }

        /* GLITCH */
        .glitch {
            font-size: 20px;
            margin-bottom: 10px;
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

        .card p {
            font-size: 14px;
            margin-top: 10px;
            opacity: 0.8;
        }

        /* BOTÃO */
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px;
            width: 100%;
            border: 1px solid #00ffcc;
            color: #00ffcc;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background: #00ffcc;
            color: black;
            box-shadow: 0 0 10px #00ffcc;
        }

        /* 📱 MOBILE */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                align-items: center;
                width: 100%;
            }

            .card {
                width: 90%;
                height: auto;
            }

            body {
                overflow-y: auto;
            }
        }
    </style>
</head>

<body>
<button class="logout" onclick="window.location.href='logout.php'">Sair</button>
    <canvas id="matrix"></canvas>

    <div class="overlay"></div>

    <div class="container">
    
        <div class="card">
            <h2 class="glitch">CONTRATO</h2>
            <a href="Contrato/index.html" class="btn">Acessar</a>
            
        </div>

        <div class="card">
            <h2 class="glitch">CRLV</h2>
            <p>Gerenciar documentos CRLV</p>
            <a href="CRLV/index.html" class="btn">Acessar</a>
        </div>

        <div class="card">
            <h2 class="glitch">TEMPLATE</h2>
            <p>Modelos e padrões</p>
            <a href="Template/index.html" class="btn">Acessar</a>
        </div>
    </div>

    </div>

    <script>
        const canvas = document.getElementById("matrix");
        const ctx = canvas.getContext("2d");

        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        const letters = "01ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        const fontSize = 16;
        const columns = canvas.width / fontSize;

        const drops = [];

        for (let x = 0; x < columns; x++) {
            drops[x] = 1;
        }

        function draw() {
            ctx.fillStyle = "rgba(0, 0, 0, 0.05)";
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            ctx.fillStyle = "#00ffcc";
            ctx.font = fontSize + "px monospace";

            for (let i = 0; i < drops.length; i++) {
                const text = letters.charAt(Math.floor(Math.random() * letters.length));
                ctx.fillText(text, i * fontSize, drops[i] * fontSize);

                if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                    drops[i] = 0;
                }

                drops[i]++;
            }
        }

        setInterval(draw, 35);

        window.addEventListener("resize", () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });
    </script>

</body>

</html>