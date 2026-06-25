<?php
$tema = $_GET['tema'] ?? '';

if ($tema === 'claro' || $tema === 'escuro') {
    setcookie('tema', $tema, time() + (30 * 24 * 60 * 60), '/');

} elseif ($tema === 'remover') {

    setcookie('tema', '', time() - 3600, '/');

}


header("Location: index.php");
exit;
?>
