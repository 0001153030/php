<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["nome"])) {
    $nome = htmlspecialchars($_POST["nome"]);
    echo "<h2>Bem-vindo(a), $nome!</h2>";
} else {
     ?>
    <form method="post">
        <label for="nome">Digite seu nome:</label>
        <input type="text" id="nome" name="nome" required>
        <button type="submit">Enviar</button>
    </form>
    <?php
}
?>
