<?php
require_once 'config.php';

$panier = $_SESSION['panier'] ?? [];
$total  = 0;
foreach ($panier as $item) {
    $total += $item['prix'] * $item['quantite'];
}
$nbPanier = array_sum(array_column($panier, 'quantite'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velora — Mon Panier</title>
    <link rel="stylesheet" href="panier.css">
</head>
<body>

<!-- HEADER -->
<header>
    <nav>
        <ul class="nav-links">
            <li><a href="index.php">Accueil</a></li>
            <li><a href="index.php?genre=femme">Femme</a></li>
            <li><a href="index.php?genre=homme">Homme</a></li>
        </ul>
        <a href="index.php" class="logo">
            <span class="logo-diamond">◆</span>
            VELORA
        </a>
        <a href="panier.php" class="panier-btn">
            🛍 Panier
            <span class="panier-count"><?= $nbPanier ?></span>
        </a>
    </nav>
</header>

<div class="page">
    <h1 class="page-title">Mon <em>Panier</em></h1>
    <div class="gold-line"></div>

    <?php if (empty($panier)): ?>
        <!-- PANIER VIDE -->
        <div class="vide">
            <div class="vide-icon">🛍</div>
            <p>Votre panier est vide</p>
            <a href="index.php" class="btn-continuer">Continuer mes achats</a>
        </div>

    <?php else: ?>
        <div class="panier-layout">

            <!-- ARTICLES -->
            <div class="panier-items">
                <?php foreach ($panier as $id => $item): ?>
                <div class="panier-item">
                    <!-- Image -->
                    <div class="item-img">
                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['nom']) ?>">
                    </div>

                    

                    <div class="item-info">
                        <div class="item-nom"><?= htmlspecialchars($item['nom']) ?></div>
                        <div class="item-prix"><?= number_format($item['prix'], 2) ?> TND / unité</div>
                    </div>


                    <div class="item-quantite">
                        <a href="modifier.php?id=<?= $id ?>&action=moins" class="qty-btn">−</a>
                        <span class="qty-val"><?= $item['quantite'] ?></span>
                        <a href="modifier.php?id=<?= $id ?>&action=plus" class="qty-btn">+</a>
                    </div>

                    <!-- Sous-total -->
                    <div class="item-subtotal">
                        <?= number_format($item['prix'] * $item['quantite'], 2) ?> TND
                    </div>

                    <!-- Supprimer -->
                    <a href="supprimer.php?id=<?= $id ?>" class="item-delete" title="Supprimer">✕</a>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="resume">
                <div class="resume-title">Résumé</div>

                <div class="resume-ligne">
                    <span>Articles (<?= $nbPanier ?>)</span>
                    <span><?= number_format($total, 2) ?> TND</span>
                </div>
                <div class="resume-ligne">
                    <span>Livraison</span>
                    <span>Gratuite</span>
                </div>
                <div class="resume-ligne total">
                    <span>Total</span>
                    <span><?= number_format($total, 2) ?> TND</span>
                </div>

                <a href="commande.php" class="btn-commander">✓ Valider la commande</a>
                <a href="vider.php" class="btn-vider">Vider le panier</a>
            </div>

        </div>
    <?php endif; ?>
</div>

<footer>
    <p> Velora — Accessoires de luxe · Tunisie</p>
</footer>

</body>
</html>
