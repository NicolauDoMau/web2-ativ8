<?ph
session_start()
if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
    header("Location: index.php");
    exi
}
$nome_usuario = $_SESSION['nome_usuario'];
$hora_login   = $_SESSION['hora_login'];

// Verifica se o cookie de "lembrar" está ativo
$cookie_ativo = isset($_COOKIE['lembrar_usuario']) ? "Sim" : "Não";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Área Protegida</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Dashboard</h1>
    <p class="subtitulo">Área protegida por sessão</p>
    <div class="card">
        <h2>Bem-vindo, <?php echo htmlspecialchars($nome_usuario); ?>!</h2>
        <p>Você acessou esta página com sucesso.</p>
    </div>

    <div class="card">
        <h3>Informações da sua sessão</h3>
        <table>
            <tr>
                <td><strong>ID da Sessão:</strong></td>
                <td><?php echo session_id(); ?></td>
            </tr>
            <tr>
                <td><strong>Usuário logado:</strong></td>
                <td><?php echo htmlspecialchars($nome_usuario); ?></td>
            </tr>
            <tr>
                <td><strong>Hora do login:</strong></td>
                <td><?php echo $hora_login; ?></td>
            </tr>
            <tr>
                <td><strong>Cookie "Lembrar-me" ativo:</strong></td>
                <td><?php echo $cookie_ativo; ?></td>
            </tr>
        </table>
    </div>
    <a href="sair.php" class="btn-sair">Sair / Encerrar Sessão</a>
</div>

</body>
</html>
