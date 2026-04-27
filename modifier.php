<?php
require_once 'config.php';

if (!isset($_GET['id']) || !isset($_GET['action'])) {
    header('Location: panier.php');
    exit();
}

$id     = (int)$_GET['id'];
$action = $_GET['action'];

if (isset($_SESSION['panier'][$id])) {
    if ($action === 'plus') {
        $_SESSION['panier'][$id]['quantite']++;
    } elseif ($action === 'moins') {
        $_SESSION['panier'][$id]['quantite']--;
        // Si quantité = 0 → supprimer
        if ($_SESSION['panier'][$id]['quantite'] <= 0) {
            unset($_SESSION['panier'][$id]);
        }
    }
}

header('Location: panier.php');
exit();
?>
