<?php
require_once 'config.php';

// Vider tout le panier
$_SESSION['panier'] = [];

header('Location: panier.php');
exit();
?>
