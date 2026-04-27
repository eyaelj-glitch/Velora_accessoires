<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    header('Location: index.php');
    exit();
}

// Produits similaires (même catégorie)
$stmt2 = $pdo->prepare("SELECT * FROM produits WHERE categorie = ? AND id != ? LIMIT 4");
$stmt2->execute([$p['categorie'], $id]);
$similaires = $stmt2->fetchAll();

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
    <title>Velora — <?= htmlspecialchars($p['nom']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --creme:#f5f0e8; --creme-2:#ede8dc; --creme-3:#e0d8cc;
            --beige:#d9ccb8; --gold:#b8954a; --gold-light:#d4af6e;
            --gold-dark:#8c6e30; --brun:#6b5740; --noir:#1a1410;
            --gris:#7a6e64; --blanc:#fdfaf5;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Jost',sans-serif; background:var(--blanc); color:var(--noir); }

        /* HEADER */
        header { position:fixed; top:0; left:0; right:0; z-index:1000; background:rgba(253,250,245,0.97); backdrop-filter:blur(12px); border-bottom:1px solid var(--creme-3); }
        nav { max-width:1300px; margin:0 auto; padding:1.1rem 2.5rem; display:flex; align-items:center; justify-content:space-between; }
        .nav-links { display:flex; gap:2.5rem; list-style:none; }
        .nav-links a { text-decoration:none; color:var(--gris); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase; transition:color 0.3s; }
        .nav-links a:hover { color:var(--gold); }
        .logo { font-family:'Cormorant Garamond',serif; font-size:1.9rem; font-weight:300; letter-spacing:0.4em; color:var(--noir); text-decoration:none; text-transform:uppercase; display:flex; flex-direction:column; align-items:center; line-height:1; }
        .logo-diamond { color:var(--gold); font-size:1rem; margin-bottom:0.15rem; }
        .panier-btn { background:var(--gold); color:white; padding:0.65rem 1.6rem; font-family:'Jost',sans-serif; font-size:0.68rem; letter-spacing:0.18em; text-transform:uppercase; text-decoration:none; display:flex; align-items:center; gap:0.6rem; transition:background 0.3s; font-weight:500; }
        .panier-btn:hover { background:var(--gold-dark); }
        .panier-count { background:white; color:var(--gold); border-radius:50%; width:18px; height:18px; font-size:0.62rem; font-weight:700; display:flex; align-items:center; justify-content:center; }

        /* BREADCRUMB */
        .breadcrumb { max-width:1300px; margin:0 auto; padding:6rem 2.5rem 0; font-size:0.68rem; color:var(--gris); letter-spacing:0.1em; }
        .breadcrumb a { color:var(--gris); text-decoration:none; transition:color 0.3s; }
        .breadcrumb a:hover { color:var(--gold); }
        .breadcrumb span { color:var(--gold); margin:0 0.5rem; }

        /* PRODUIT DETAIL */
        .detail-section { max-width:1300px; margin:0 auto; padding:2rem 2.5rem 4rem; display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:start; }

        /* IMAGE */
        .detail-img { background:var(--creme); aspect-ratio:1; overflow:hidden; position:relative; }
        .detail-img img { width:100%; height:100%; object-fit:cover; display:block; transition:transform 0.5s; }
        .detail-img:hover img { transform:scale(1.05); }
        .badge-genre { position:absolute; top:1rem; left:1rem; background:white; border:1px solid var(--beige); color:var(--brun); font-size:0.55rem; letter-spacing:0.15em; text-transform:uppercase; padding:0.3rem 0.7rem; font-weight:500; }

        /* INFO */
        .detail-info { padding-top: 1rem; }
        .detail-eyebrow { font-size:0.62rem; letter-spacing:0.25em; text-transform:uppercase; color:var(--gold); margin-bottom:0.8rem; font-weight:500; }
        .detail-nom { font-family:'Cormorant Garamond',serif; font-size:clamp(2rem,4vw,3rem); font-weight:300; line-height:1.1; margin-bottom:1rem; }
        .gold-line { width:40px; height:1px; background:var(--gold); margin:1.2rem 0; }
        .detail-desc { font-size:0.82rem; color:var(--gris); line-height:1.9; margin-bottom:1.5rem; }

        .detail-meta { display:flex; flex-direction:column; gap:0.6rem; margin-bottom:2rem; }
        .meta-ligne { display:flex; align-items:center; gap:0.8rem; font-size:0.72rem; }
        .meta-label { color:var(--gris); letter-spacing:0.1em; text-transform:uppercase; font-size:0.62rem; min-width:80px; }
        .meta-val { color:var(--noir); font-weight:500; }
        .stock-ok { color:#2c7a2c; }
        .stock-low { color:#c0392b; }

        .detail-prix { font-family:'Cormorant Garamond',serif; font-size:2.5rem; font-weight:300; color:var(--noir); margin-bottom:2rem; }
        .detail-prix small { font-family:'Jost',sans-serif; font-size:0.9rem; color:var(--gris); margin-left:0.3rem; }

        .btn-ajouter-detail {
            display:inline-block; background:var(--gold); color:white;
            padding:1rem 3rem; text-decoration:none;
            font-family:'Jost',sans-serif; font-size:0.75rem;
            letter-spacing:0.22em; text-transform:uppercase; font-weight:500;
            transition:background 0.3s; border:none; cursor:pointer;
        }
        .btn-ajouter-detail:hover { background:var(--gold-dark); }

        .btn-retour { display:inline-block; color:var(--gris); text-decoration:none; font-size:0.68rem; letter-spacing:0.1em; margin-top:1rem; transition:color 0.3s; }
        .btn-retour:hover { color:var(--gold); }

        /* SIMILAIRES */
        .similaires-section { max-width:1300px; margin:0 auto; padding:0 2.5rem 5rem; }
        .similaires-title { font-family:'Cormorant Garamond',serif; font-size:2rem; font-weight:300; margin-bottom:0.5rem; }
        .similaires-title em { font-style:italic; color:var(--gold); }
        .gold-line-center { width:40px; height:1px; background:var(--gold); margin:0.8rem 0 2rem; }
        .similaires-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:1.2rem; }

        .sim-card { background:white; border:1px solid var(--creme-3); overflow:hidden; transition:all 0.3s; text-decoration:none; color:inherit; display:block; }
        .sim-card:hover { border-color:var(--gold-light); box-shadow:0 8px 25px rgba(184,149,74,0.12); transform:translateY(-3px); }
        .sim-img { aspect-ratio:1; background:var(--creme); overflow:hidden; }
        .sim-img img { width:100%; height:100%; object-fit:cover; transition:transform 0.4s; display:block; }
        .sim-card:hover .sim-img img { transform:scale(1.06); }
        .sim-body { padding:1rem 1.2rem; }
        .sim-nom { font-family:'Cormorant Garamond',serif; font-size:1.1rem; margin-bottom:0.3rem; }
        .sim-prix { font-size:0.78rem; color:var(--gold); font-weight:500; }

        /* TOAST */
        .toast { position:fixed; bottom:2rem; right:2rem; background:var(--noir); color:white; padding:1rem 1.8rem; font-size:0.72rem; letter-spacing:0.08em; opacity:0; transform:translateY(15px); transition:all 0.35s; z-index:9999; pointer-events:none; border-left:3px solid var(--gold); }
        .toast.show { opacity:1; transform:translateY(0); }

        footer { background:var(--creme); border-top:1px solid var(--creme-3); padding:2rem; text-align:center; font-size:0.65rem; letter-spacing:0.15em; text-transform:uppercase; color:var(--gris); }
    </style>
</head>
<body>

<header>
    <nav>
        <ul class="nav-links">
            <li><a href="index.php">Accueil</a></li>
            <li><a href="index.php?genre=femme">Femme</a></li>
            <li><a href="index.php?genre=homme">Homme</a></li>
        </ul>
        <a href="index.php" class="logo"><span class="logo-diamond">◆</span>VELORA</a>
        <a href="panier.php" class="panier-btn">🛍 Panier<span class="panier-count"><?= $nbPanier ?></span></a>
    </nav>
</header>

<!-- BREADCRUMB -->
<div class="breadcrumb">
    <a href="index.php">Accueil</a>
    <span>›</span>
    <a href="index.php?categorie=<?= $p['categorie'] ?>"><?= ucfirst($p['categorie']) ?></a>
    <span>›</span>
    <?= htmlspecialchars($p['nom']) ?>
</div>

<!-- DETAIL -->
<div class="detail-section">
    <div class="detail-img">
        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
        <span class="badge-genre"><?= ucfirst($p['genre']) ?></span>
    </div>

    <div class="detail-info">
        <div class="detail-eyebrow"><?= ucfirst($p['categorie']) ?></div>
        <h1 class="detail-nom"><?= htmlspecialchars($p['nom']) ?></h1>
        <div class="gold-line"></div>
        <p class="detail-desc"><?= htmlspecialchars($p['description']) ?></p>

        <div class="detail-meta">
            <div class="meta-ligne">
                <span class="meta-label">Genre</span>
                <span class="meta-val"><?= ucfirst($p['genre']) ?></span>
            </div>
            <div class="meta-ligne">
                <span class="meta-label">Catégorie</span>
                <span class="meta-val"><?= ucfirst($p['categorie']) ?></span>
            </div>
            <div class="meta-ligne">
                <span class="meta-label">Stock</span>
                <span class="meta-val <?= $p['stock'] > 3 ? 'stock-ok' : 'stock-low' ?>">
                    <?= $p['stock'] > 0 ? ($p['stock'] <= 3 ? '⚠ Stock limité ('.$p['stock'].' restants)' : '✓ En stock') : '✕ Épuisé' ?>
                </span>
            </div>
        </div>

        <div class="detail-prix"><?= number_format($p['prix'], 2) ?><small>TND</small></div>

        <?php if ($p['stock'] > 0): ?>
            <a href="ajouter.php?id=<?= $p['id'] ?>" class="btn-ajouter-detail" id="btnAjouter">+ Ajouter au panier</a>
        <?php else: ?>
            <span style="font-size:0.8rem;color:var(--gris);letter-spacing:0.1em;text-transform:uppercase;">Article épuisé</span>
        <?php endif; ?>

        <br>
        <a href="javascript:history.back()" class="btn-retour">← Retour</a>
    </div>
</div>

<!-- SIMILAIRES -->
<?php if (!empty($similaires)): ?>
<div class="similaires-section">
    <h2 class="similaires-title">Vous aimerez <em>aussi</em></h2>
    <div class="gold-line-center"></div>
    <div class="similaires-grid">
        <?php foreach ($similaires as $s): ?>
        <a href="produit-detail.php?id=<?= $s['id'] ?>" class="sim-card">
            <div class="sim-img">
                <img src="<?= htmlspecialchars($s['image']) ?>" alt="<?= htmlspecialchars($s['nom']) ?>">
            </div>
            <div class="sim-body">
                <div class="sim-nom"><?= htmlspecialchars($s['nom']) ?></div>
                <div class="sim-prix"><?= number_format($s['prix'], 2) ?> TND</div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="toast" id="toast"></div>

<footer>VELORA — Accessoires de luxe · Tunisie</footer>

<script>
const btn = document.getElementById('btnAjouter');
if (btn) {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        fetch(this.href).then(() => {
            const count = document.querySelector('.panier-count');
            count.textContent = parseInt(count.textContent || 0) + 1;
            const toast = document.getElementById('toast');
            toast.textContent = '✓ Article ajouté au panier';
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        });
    });
}
</script>
</body>
</html>
