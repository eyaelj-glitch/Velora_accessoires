<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header('Location: panier.php');
    exit();
}

$id = (int)$_GET['id'];

// Supprimer du panier
if (isset($_SESSION['panier'][$id])) {
    unset($_SESSION['panier'][$id]);
}

header('Location: panier.php');
exit();
?>
