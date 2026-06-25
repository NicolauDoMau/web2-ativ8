<?ph
$tema = "claro"; // valor padrão

if (isset($_COOKIE['tema'])) {
    $valor_cookie = $_COOKIE['tema'];
    // Validação: aceita apenas "claro" ou "escuro" para segurança
    if ($valor_cookie === 'claro' || $valor_cookie === 'escuro') {
        $tema = $valor_cookie;
    }
}
$classe_body = "tema-" . $tema;

$texto_botao  = ($tema === 'claro') ? "Mudar para Tema Escuro" : "Mudar para Tema Claro";
$proximo_tema = ($tema === 'claro') ? "escuro" : "claro";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Preferência de Tema - Cookies</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $classe_body; ?>">

<div class="container">
    <h1>Preferência de Tema</h1>
    <p class="subtitulo">Apostila 8 — Cookies em PHP</p>
    <div class="card">
        <h2>Tema atual: <span class="destaque"><?php echo ucfirst($tema); ?></span></h2>
        <p>
            Esta preferência é salva em um <strong>cookie</strong> no seu navegador.<br>
            Se você fechar e reabrir esta página, o tema será mantido!
        </p>
    </div>

    <a
        href="set_tema.php?tema=<?php echo $proximo_tema; ?>"
        class="btn-tema"
    >
        <?php echo $texto_botao; ?>
    </a>

    <div class="card info-cookie">
        <h3>Detalhes do Cookie</h3>
        <?php if (isset($_COOKIE['tema'])): ?>
            <table>
                <tr>
                    <td><strong>Nome:</strong></td>
                    <td>tema</td>
                </tr>
                <tr>
                    <td><strong>Valor salvo:</strong></td>
                    <td><?php echo htmlspecialchars($_COOKIE['tema']); ?></td>
                </tr>
                <tr>
                    <td><strong>Duração:</strong></td>
                    <td>30 dias</td>
                </tr>
            </table>
        <?php else: ?>
            <p>Nenhum cookie de tema encontrado. Clique no botão acima para definir um tema.</p>
        <?php endif; ?>
    </div>

   
    <a href="set_tema.php?tema=remover" class="btn-remover">Remover Cookie de Tema</a>
</div>

</body>
</html>
