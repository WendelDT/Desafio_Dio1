<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste PHP - Hello World</title>
    <style>

        body, html {
            height: 100%;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
        }

        .container {
            text-align: center;
        }

        button {
            padding: 15px 30px;
            font-size: 18px;
            cursor: pointer;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        #mensagem {
            margin-top: 20px;
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>

    <div class="container">
        <form method="post">
            <button type="submit" name="botao_clicado">Aperte aqui</button>
        </form>

        <div id="mensagem">
            <?php
                // Verifica se o botão foi apertado via POST
                if (isset($_POST['botao_clicado'])) {
                    echo "Hello World!";
                }
            ?>
        </div>
    </div>

</body>
</html>
