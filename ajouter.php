
<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = (int)$_GET['id'];

// Récupérer le produit
$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if (!$produit) {
    header('Location: index.php');
    exit();
}

// Ajouter au panier (session)
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

if (isset($_SESSION['panier'][$id])) {
    // Produit déjà dans le panier → augmenter quantité
    $_SESSION['panier'][$id]['quantite']++;
} else {
    // Nouveau produit
    $_SESSION['panier'][$id] = [
        'id'       => $produit['id'],
        'nom'      => $produit['nom'],
        'prix'     => $produit['prix'],
        'image'    => $produit['image'],
        'quantite' => 1
    ];
}

// Retourner à la page précédente
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit();
?>
