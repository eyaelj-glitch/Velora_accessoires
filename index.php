<?php
require_once 'config.php';

$genre = isset($_GET['genre']) ? $_GET['genre'] : 'tous';
$categorie = isset($_GET['categorie']) ? $_GET['categorie'] : 'tous';

if ($genre === 'tous' && $categorie === 'tous') {
    $stmt = $pdo->query("SELECT * FROM produits ORDER BY id");
}
 elseif ($genre !== 'tous' && $categorie === 'tous') {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE genre = ? ORDER BY id");
    $stmt->execute([$genre]);
}
 elseif ($genre === 'tous' && $categorie !== 'tous') {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE categorie = ? ORDER BY id");
    $stmt->execute([$categorie]);
}
 else {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE genre = ? AND categorie = ? ORDER BY id");
    $stmt->execute([$genre, $categorie]);
}
$produits = $stmt->fetchAll();

$nbPanier = 0;
if (isset($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $item) {
        $nbPanier += $item['quantite'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velora — Accessoires de Luxe</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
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
        <a href="admin.php" class="panier-btn">Admin</a>
    </nav>
</header>


<section class="hero">
    <div class="hero-content">
        <span class="hero-eyebrow">Collection Exclusive 2026</span>
        <h1 class="hero-title">Elegant<br><em>Jewelry</em></h1>
        <p class="hero-sub">
            Bijoux · Montres · Bracelets<br>
            Colliers — Femme &amp; Homme
        </p>
        <a href="#produits" class="hero-cta">Shop Now</a>
    </div>

    <div class="hero-image">
        <img class="hero-image-sizer" src="hero.jpg" alt="">
        <img class="hero-bg" src="uploads/produits/hero.jpg" alt="Velora Jewelry">
    </div>
</section>

<!-- CATEGORIES -->
<div class="categories-bar">
    <div class="categories-inner">

        <a href="index.php" class="cat-item <?= $categorie === 'tous' && $genre === 'tous' ? 'active' : '' ?>">
            <div class="cat-icon">
                <img src="uploads/produits/tous.jpg" alt="Tous">
            </div>
            <span class="cat-nom">Tous</span>
        </a>

        <a href="index.php?categorie=bracelet" class="cat-item <?= $categorie === 'bracelet' ? 'active' : '' ?>">
            <div class="cat-icon">
                <img src="uploads/produits/braceletsCA.jpg" alt="Bracelets">
            </div>
            <span class="cat-nom">Bracelets</span>
        </a>

        <a href="index.php?categorie=bague" class="cat-item <?= $categorie === 'bague' ? 'active' : '' ?>">
            <div class="cat-icon">
                <img src="uploads/produits/baguesCA.jpg" alt="Bagues">
            </div>
            <span class="cat-nom">Bagues</span>
        </a>

        <a href="index.php?categorie=collier" class="cat-item <?= $categorie === 'collier' ? 'active' : '' ?>">
            <div class="cat-icon">
                <img src="uploads/produits/colliersCA.jpg" alt="Colliers">
            </div>
            <span class="cat-nom">Colliers</span>
        </a>

        <a href="index.php?categorie=boucles" class="cat-item <?= $categorie === 'boucles' ? 'active' : '' ?>">
            <div class="cat-icon">
                <img src="uploads/produits/bouc.jpg" alt="Boucles">
            </div>
            <span class="cat-nom">Boucles</span>
        </a>

        <a href="index.php?categorie=montre" class="cat-item <?= $categorie === 'montre' ? 'active' : '' ?>">
            <div class="cat-icon">
                <img src="uploads/produits/montreCA.jpg" alt="Montres">
            </div>
            <span class="cat-nom">Montres</span>
        </a>

    </div>
</div>

<!-- GENRE FILTER -->
<div class="filtres-genre">
    <a href="index.php<?= $categorie !== 'tous' ? '?categorie='.$categorie : '' ?>" class="genre-btn <?= $genre === 'tous' ? 'active' : '' ?>">Tous</a>
    <a href="index.php?genre=femme<?= $categorie !== 'tous' ? '&categorie='.$categorie : '' ?>" class="genre-btn <?= $genre === 'femme' ? 'active' : '' ?>">Femme</a>
    <a href="index.php?genre=homme<?= $categorie !== 'tous' ? '&categorie='.$categorie : '' ?>" class="genre-btn <?= $genre === 'homme' ? 'active' : '' ?>">Homme</a>
</div>

<!-- PRODUITS -->
<section class="produits-section" id="produits">
    <div class="produits-header">
        <p class="produits-count"><span><?= count($produits) ?></span> article<?= count($produits) > 1 ? 's' : '' ?></p>
    </div>

    <div class="produits-grid">
        <?php if (empty($produits)): ?>
            <div style="grid-column:1/-1;text-align:center;padding:5rem;">
                <p style="font-family:'Cormorant Garamond',serif;font-size:1.5rem;color:var(--gris);">Aucun article trouvé</p>
            </div>
        <?php else: ?>
            <?php foreach ($produits as $p): ?>
            <div class="card" onclick="window.location='produit-detail.php?id=<?= $p['id'] ?>'" style="cursor:pointer;">
    <div class="card-img">
                    <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                    <span class="badge-genre"><?= ucfirst(htmlspecialchars($p['genre'])) ?></span>
                </div>
                <div class="card-body">
                    <div class="card-categorie"><?= ucfirst(htmlspecialchars($p['categorie'])) ?></div>
                    <div class="card-nom"><?= htmlspecialchars($p['nom']) ?></div>
                    <div class="card-desc"><?= htmlspecialchars($p['description']) ?></div>
                    <div class="divider"></div>
                    <div class="card-footer">
                        <div>
                            <div class="card-prix"><?= number_format($p['prix'], 2) ?><small>TND</small></div>
                            <?php if ($p['stock'] <= 3 && $p['stock'] > 0): ?>
                                <div class="stock-low">⚠ Stock limité</div>
                            <?php endif; ?>
                        </div>
                        <?php if ($p['stock'] > 0): ?>
                            <a href="ajouter.php?id=<?= $p['id'] ?>" class="btn-ajouter" data-nom="<?= htmlspecialchars($p['nom']) ?>">+ Panier</a>
                        <?php else: ?>
                            <span style="font-size:0.62rem;color:var(--gris);letter-spacing:0.1em;">ÉPUISÉ</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- TOAST -->
<div class="toast" id="toast"></div>

<!-- FOOTER -->
<footer>
    <span class="footer-logo">VELORA</span>
    <div class="gold-line"></div>
    <p class="footer-text">Accessoires de luxe · Femme &amp; Homme · Tunisie</p>
</footer>

<script>
document.querySelectorAll('.btn-ajouter').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const id = new URL(this.href, location.href).searchParams.get('id');
        const nom = this.dataset.nom;
        fetch('ajouter.php?id=' + id).then(() => {
            const count = document.querySelector('.panier-count');
            count.textContent = parseInt(count.textContent || 0) + 1;
            const toast = document.getElementById('toast');
            toast.textContent = '✓ ' + nom + ' ajouté au panier';
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        });
    });
});
</script>
</body>
</html>
