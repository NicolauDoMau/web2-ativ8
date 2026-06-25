<?ph
session_start();

// Verifica se os dados vieram via POST (formulário enviado)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$usuario = trim($_POST['usuario'] ?? '');
$senha   = trim($_POST['senha']   ?? '');
$lembrar = isset($_POST['lembrar']) ? true : false;

$usuario_correto = "admin";
$senha_correta   = "1234";

if ($usuario === $usuario_correto && $senha === $senha_correta) {

    session_regenerate_id(true);

    // Salva dados na sessão
    $_SESSION['usuario_logado'] = true;
    $_SESSION['nome_usuario']   = $usuario;
    $_SESSION['hora_login']     = date('H:i:s')
    if ($lembrar) {
        setcookie('lembrar_usuario', $usuario, time() + (30 * 24 * 60 * 60), '/');
    } else 
        setcookie('lembrar_usuario', '', time() - 3600, '/');
    
    header("Location: dashboard.php");
    exit;

} else {

    // Redireciona de volta ao login com mensagem de erro
    header("Location: index.php?erro=invalido");
    exit;
}
?>
