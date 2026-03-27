<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Eventos da ETEC</title>
</head>
<body>
    <h1>Agenda de Eventos da ETEC</h1>

    <h2>Consultar eventos (GET)</h2>
    <a href="get.php" target="_blank">Executar endpoint GET</a>

    <h2>Cadastrar evento (POST)</h2>
    <form action="post.php" method="POST">
        <label for="titulo">Título:</label><br>
        <input type="text" name="titulo" id="titulo" required><br><br>

        <label for="data">Data:</label><br>
        <input type="date" name="data" id="data" required><br><br>

        <label for="local">Local:</label><br>
        <input type="text" name="local" id="local" required><br><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>