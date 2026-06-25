<?ph
session_start();

if (isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'] === true) {
    header("Location: dashboard.php");
    exit;
}
$usuario_salvo = "";
if (isset($_COOKIE['lembrar_usuario'])) {
    $usuario_salvo = htmlspecialchars($_COOKIE['lembrar_usuario']); // Proteção contra XSS
}
$erro = "";
if (isset($_GET['erro'])) {
    if ($_GET['erro'] === 'invalido') {
        $erro = "Usuário ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Exemplo Sessions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Sistema de Login</h1>
    <p class="subtitulo">Apostila 8 — Sessions e Cookies</p>
    <?php if ($erro): ?>
        <p class="erro"><?php echo $erro; ?></p>
    <?php endif; ?>

    <form action="validar.php" method="POST">

        <label for="usuario">Usuário:</label
        <input
            type="text"
            id="usuario"
            name="usuario"
            value="<?php echo $usuario_salvo; ?>"
            placeholder="Digite seu usuário"
            required
        >

        <label for="senha">Senha:</label>
        <input
            type="password"
            id="senha"
            name="senha"
            placeholder="Digite sua senha"
            required
        >
        <div class="checkbox-linha">
            <input type="checkbox" id="lembrar" name="lembrar" value="1">
            <label for="lembrar">Lembrar meu usuário</label>
        </div>

        <button type="submit">Entrar</button>
    </form>

    <div class="dica">
        <strong>Usuário de teste:</strong> admin &nbsp;|&nbsp; <strong>Senha:</strong> 1234
    </div>
</div>

</body>
</html>
