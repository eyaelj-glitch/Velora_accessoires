<?php
require_once 'config.php';

$ADMIN_PASSWORD = 'velora2026'; 

if (!isset($_SESSION['admin'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
        if ($_POST['password'] === $ADMIN_PASSWORD) {
            $_SESSION['admin'] = true;
        } else {
            $errLogin = true;
        }
    }
    if (!isset($_SESSION['admin'])) {
        // Afficher le formulaire de connexion
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Velora Admin</title>
            <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
            <style>
                *{margin:0;padding:0;box-sizing:border-box}
                body{font-family:'Jost',sans-serif;background:#f5f0e8;
                min-height:100vh;display:flex;align-items:center;
                justify-content:center;}
                .box{background:white;padding:3rem;width:100%;
                max-width:380px;border:1px solid #e0d8cc;text-align:center;}
                .logo{font-family:'Cormorant Garamond',serif;
                
                font-size:2rem;font-weight:300;letter-spacing:0.4em;color:#1a1410;margin-bottom:0.3rem;}
                .logo-sub{font-size:0.6rem;letter-spacing:0.3em;
                text-transform:uppercase;color:#b8954a;margin-bottom:2rem;}
                .gold-line{width:40px;height:1px;background:#b8954a;
                margin:1rem auto 2rem;}
                input{width:100%;padding:0.8rem 1rem;border:1px solid #e0d8cc;
                font-family:'Jost',sans-serif;font-size:0.85rem;outline:none;transition:border-color 0.3s;margin-bottom:1rem;}
                input:focus{border-color:#b8954a;}
                button{width:100%;background:#b8954a;color:white;
                border:none;padding:0.9rem;font-family:'Jost',sans-serif;font-size:0.72rem;letter-spacing:0.22em;text-transform:uppercase;font-weight:500;cursor:pointer;transition:background 0.3s;}
                button:hover{background:#8c6e30;}
                .err{color:#c0392b;font-size:0.75rem;margin-bottom:1rem;}
            </style>
        </head>
        <body>
            <div class="box">
                <div class="logo">VELORA</div>
                <div class="logo-sub">Administration</div>
                <div class="gold-line"></div>
                <?php if (isset($errLogin)): ?>
                    <p class="err">⚠ Mot de passe incorrect</p>
                <?php endif; ?>
                <form method="POST">
                    <input type="password" name="password" placeholder="Mot de passe admin" autofocus>
                    <button type="submit">Accéder →</button>
                </form>
            </div>
        </body>
        </html>
        <?php
        exit();
    }
}

// Déconnexion
if (isset($_GET['logout'])) {
    unset($_SESSION['admin']);
    header('Location: admin.php');
    exit();
}

// ── Changer statut commande ───────────────────────
if (isset($_GET['statut']) && isset($_GET['id'])) {
    $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?")
        ->execute([$_GET['statut'], (int)$_GET['id']]);
    header('Location: admin.php');
    exit();
}

// ── Récupérer les données ─────────────────────────
$stats = [
    'commandes'  => $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn(),
    'en_attente' => $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut='en_attente'")->fetchColumn(),
    'total_ca'   => $pdo->query("SELECT SUM(total) FROM commandes")->fetchColumn() ?? 0,
    'produits'   => $pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn(),
];

// Commandes
$filtre = $_GET['filtre'] ?? 'tous';
if ($filtre === 'tous') {
    $commandes = $pdo->query("SELECT * FROM commandes ORDER BY date_commande DESC")->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT * FROM commandes WHERE statut = ? ORDER BY date_commande DESC");
    $stmt->execute([$filtre]);
    $commandes = $stmt->fetchAll();
}

// Détails par commande
function getDetails(PDO $pdo, int $idCommande): array {
    $stmt = $pdo->prepare("
        SELECT cd.*, p.nom, p.image
        FROM commande_details cd
        JOIN produits p ON p.id = cd.id_produit
        WHERE cd.id_commande = ?
    ");
    $stmt->execute([$idCommande]);
    return $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velora — Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --creme:#f5f0e8; --creme-3:#e0d8cc;
            --gold:#b8954a; --gold-dark:#8c6e30;
            --noir:#1a1410; --gris:#7a6e64; --blanc:#fdfaf5;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Jost',sans-serif; background:#f0ebe2; color:var(--noir); min-height:100vh; display:flex; }

        /* SIDEBAR */
        .sidebar {
            width: 240px; min-height:100vh;
            background: var(--noir);
            display: flex; flex-direction:column;
            position: fixed; top:0; left:0; bottom:0;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            text-align: center;
        }

        .sidebar-logo .logo-text {
            font-family:'Cormorant Garamond',serif;
            font-size:1.6rem; font-weight:300;
            letter-spacing:0.4em; color:white;
            text-transform:uppercase;
        }

        .sidebar-logo .logo-sub {
            font-size:0.55rem; letter-spacing:0.25em;
            text-transform:uppercase; color:var(--gold);
            margin-top:0.3rem;
        }

        .sidebar-nav { padding:1.5rem 0; flex:1; }

        .nav-item {
            display:flex; align-items:center; gap:0.8rem;
            padding:0.85rem 1.5rem;
            color:rgba(255,255,255,0.5);
            text-decoration:none;
            font-size:0.72rem; letter-spacing:0.12em;
            text-transform:uppercase;
            transition:all 0.3s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover, .nav-item.active {
            color:white;
            background:rgba(255,255,255,0.05);
            border-left-color:var(--gold);
        }

        .sidebar-footer {
            padding:1.5rem;
            border-top:1px solid rgba(255,255,255,0.08);
        }

        .btn-logout {
            display:block; text-align:center;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.1);
            color:rgba(255,255,255,0.5);
            padding:0.6rem; text-decoration:none;
            font-size:0.65rem; letter-spacing:0.15em;
            text-transform:uppercase;
            transition:all 0.3s;
        }

        .btn-logout:hover { background:rgba(255,255,255,0.1); color:white; }

        .main { margin-left:240px; flex:1; padding:2.5rem; }

        .page-header {
            display:flex; align-items:center;
            justify-content:space-between;
            margin-bottom:2.5rem;
        }

        .page-header h1 {
            font-family:'Cormorant Garamond',serif;
            font-size:2.2rem; font-weight:300;
        }

        .page-header h1 em { font-style:italic; color:var(--gold); }

        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; margin-bottom:2.5rem; }

        .stat-card {
            background:white; border:1px solid var(--creme-3);
            padding:1.5rem; position:relative; overflow:hidden;
        }

        .stat-card::before {
            content:''; position:absolute;
            top:0; left:0; right:0; height:3px;
            background:var(--gold);
        }

        .stat-val {
            font-family:'Cormorant Garamond',serif;
            font-size:2.5rem; font-weight:300;
            color:var(--noir); line-height:1;
            margin-bottom:0.4rem;
        }

        .stat-label {
            font-size:0.62rem; letter-spacing:0.18em;
            text-transform:uppercase; color:var(--gris);
        }

        .filtres-bar {
            display:flex; align-items:center; gap:0.6rem;
            margin-bottom:1.5rem;
        }

        .filtre-btn {
            background:none; border:1px solid var(--creme-3);
            color:var(--gris); padding:0.45rem 1.1rem;
            font-family:'Jost',sans-serif; font-size:0.65rem;
            letter-spacing:0.15em; text-transform:uppercase;
            cursor:pointer; text-decoration:none;
            transition:all 0.3s; display:inline-block;
        }

        .filtre-btn:hover, .filtre-btn.active {
            background:var(--gold); border-color:var(--gold); color:white;
        }

        /* TABLE COMMANDES */
        .table-box { background:white; border:1px solid var(--creme-3); overflow:hidden; }

        .table-header {
            padding:1.2rem 1.5rem;
            border-bottom:1px solid var(--creme-3);
            font-size:0.65rem; letter-spacing:0.18em;
            text-transform:uppercase; color:var(--gris);
            display:grid; grid-template-columns:60px 1fr 1fr 120px 120px 160px;
            gap:1rem; align-items:center;
        }

        .commande-row {
            border-bottom:1px solid var(--creme-3);
            transition:background 0.2s;
        }

        .commande-row:last-child { border-bottom:none; }
        .commande-row:hover { background:var(--blanc); }

        .commande-main {
            padding:1.2rem 1.5rem;
            display:grid; grid-template-columns:60px 1fr 1fr 120px 120px 160px;
            gap:1rem; align-items:center;
            cursor:pointer;
        }

        .cmd-id { font-family:'Cormorant Garamond',serif; font-size:1.2rem; color:var(--gold); }
        .cmd-date { font-size:0.75rem; color:var(--gris); }
        .cmd-total { font-family:'Cormorant Garamond',serif; font-size:1.1rem; }

        .badge {
            display:inline-block; padding:0.3rem 0.8rem;
            font-size:0.58rem; letter-spacing:0.12em;
            text-transform:uppercase; font-weight:500;
        }

        .badge-attente { background:#fff8e6; color:#b8954a; border:1px solid #e4c97e; }
        .badge-confirme { background:#e8f5e9; color:#2c7a2c; border:1px solid #a5d6a7; }
        .badge-livre { background:#e3f2fd; color:#1565c0; border:1px solid #90caf9; }
        .badge-annule { background:#ffebee; color:#c0392b; border:1px solid #ef9a9a; }

        /* ACTIONS STATUT */
        .statut-actions { display:flex; gap:0.4rem; flex-wrap:wrap; }
        .statut-btn {
            padding:0.28rem 0.6rem; border:none;
            font-family:'Jost',sans-serif; font-size:0.55rem;
            letter-spacing:0.1em; text-transform:uppercase;
            cursor:pointer; text-decoration:none;
            transition:opacity 0.2s; display:inline-block;
        }
        .statut-btn:hover { opacity:0.8; }
        .btn-confirme { background:#2c7a2c; color:white; }
        .btn-livre    { background:#1565c0; color:white; }
        .btn-annule   { background:#c0392b; color:white; }
        .btn-attente  { background:#b8954a; color:white; }

        /* DÉTAILS ACCORDION */
        .commande-details {
            display:none; padding:0 1.5rem 1.5rem;
            border-top:1px solid var(--creme-3);
            background:var(--blanc);
        }

        .commande-details.open { display:block; }

        .details-title {
            font-size:0.62rem; letter-spacing:0.18em;
            text-transform:uppercase; color:var(--gris);
            padding:1rem 0 0.8rem;
        }

        .details-items { display:flex; flex-direction:column; gap:0.8rem; }

        .detail-item {
            display:flex; align-items:center; gap:1rem;
            padding:0.8rem; background:white;
            border:1px solid var(--creme-3);
        }

        .detail-item-img { width:50px; height:50px; object-fit:cover; background:var(--creme); }
        .detail-item-img img { width:100%; height:100%; object-fit:cover; display:block; }
        .detail-item-nom { flex:1; font-size:0.82rem; }
        .detail-item-qty { font-size:0.72rem; color:var(--gris); }
        .detail-item-prix { font-family:'Cormorant Garamond',serif; font-size:1.1rem; }

        .vide-msg { text-align:center; padding:4rem; color:var(--gris); }
        .vide-msg p { font-family:'Cormorant Garamond',serif; font-size:1.5rem; }

        /* RESPONSIVE */
        @media(max-width:1100px) {
            .stats-grid { grid-template-columns:repeat(2,1fr); }
            .table-header, .commande-main { grid-template-columns:50px 1fr 1fr 100px 100px; }
            .statut-actions { display:none; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-text">VELORA</div>
        <div class="logo-sub">Administration</div>
    </div>
    <nav class="sidebar-nav">
        <a href="admin.php" class="nav-item active">📋 Commandes</a>
        <a href="index.php" class="nav-item" target="_blank">🛍 Voir le site</a>
    </nav>
    <div class="sidebar-footer">
        <a href="admin.php?logout=1" class="btn-logout">← Déconnexion</a>
    </div>
</aside>

<main class="main">

    <div class="page-header">
        <h1>Tableau de <em>Bord</em></h1>
        <span style="font-size:0.68rem;color:var(--gris);letter-spacing:0.1em;"><?= date('d/m/Y H:i') ?></span>
    </div>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-val"><?= $stats['commandes'] ?></div>
            <div class="stat-label">Total commandes</div>
        </div>
        <div class="stat-card">
            <div class="stat-val"><?= $stats['en_attente'] ?></div>
            <div class="stat-label">En attente</div>
        </div>
        <div class="stat-card">
            <div class="stat-val"><?= number_format($stats['total_ca'], 0) ?></div>
            <div class="stat-label">Chiffre d'affaires (TND)</div>
        </div>
        <div class="stat-card">
            <div class="stat-val"><?= $stats['produits'] ?></div>
            <div class="stat-label">Produits actifs</div>
        </div>
    </div>

    <!-- FILTRES -->
    <div class="filtres-bar">
        <a href="admin.php" class="filtre-btn <?= $filtre === 'tous' ? 'active' : '' ?>">Toutes</a>
        <a href="admin.php?filtre=en_attente" class="filtre-btn <?= $filtre === 'en_attente' ? 'active' : '' ?>">En attente</a>
        <a href="admin.php?filtre=confirme" class="filtre-btn <?= $filtre === 'confirme' ? 'active' : '' ?>">Confirmées</a>
        <a href="admin.php?filtre=livre" class="filtre-btn <?= $filtre === 'livre' ? 'active' : '' ?>">Livrées</a>
        <a href="admin.php?filtre=annule" class="filtre-btn <?= $filtre === 'annule' ? 'active' : '' ?>">Annulées</a>
    </div>

    <!-- TABLE -->
    <div class="table-box">
        <div class="table-header">
            <span>#</span>
            <span>Date</span>
            <span>Total</span>
            <span>Statut</span>
            <span>Actions</span>
            <span></span>
        </div>

        <?php if (empty($commandes)): ?>
            <div class="vide-msg"><p>Aucune commande trouvée</p></div>
        <?php else: ?>
            <?php foreach ($commandes as $cmd): ?>
            <?php
                $badgeClass = match($cmd['statut']) {
                    'confirme'  => 'badge-confirme',
                    'livre'     => 'badge-livre',
                    'annule'    => 'badge-annule',
                    default     => 'badge-attente'
                };
                $badgeLabel = match($cmd['statut']) {
                    'confirme'  => 'Confirmée',
                    'livre'     => 'Livrée',
                    'annule'    => 'Annulée',
                    default     => 'En attente'
                };
                $details = getDetails($pdo, $cmd['id']);
            ?>
            <div class="commande-row">
                <div class="commande-main" onclick="toggleDetails(<?= $cmd['id'] ?>)">
                    <span class="cmd-id">#<?= $cmd['id'] ?></span>
                    <span class="cmd-date"><?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></span>
                    <span class="cmd-total"><?= number_format($cmd['total'], 2) ?> TND</span>
                    <span class="badge <?= $badgeClass ?>"><?= $badgeLabel ?></span>
                    <div class="statut-actions" onclick="event.stopPropagation()">
                        <?php if ($cmd['statut'] !== 'confirme'): ?>
                            <a href="admin.php?id=<?= $cmd['id'] ?>
                            &statut=confirme" class="statut-btn btn-confirme">✓</a>
                        <?php endif; ?>
                        <?php if ($cmd['statut'] !== 'livre'): ?>
                            <a href="admin.php?id=<?= $cmd['id'] ?>
                            &statut=livre" class="statut-btn btn-livre">📦</a>
                        <?php endif; ?>
                        <?php if ($cmd['statut'] !== 'annule'): ?>
                            <a href="admin.php?id=<?= $cmd['id'] ?>
                            &statut=annule" class="statut-btn btn-annule">✕</a>
                        <?php endif; ?>
                    </div>
                    <span style="font-size:0.65rem;color:var(--gris);text-align:right;">▼ Détails</span>
                </div>

                <!-- DÉTAILS -->
                <div class="commande-details" id="details-<?= $cmd['id'] ?>">
                    <div class="details-title"><?= count($details) ?> article<?= count($details) > 1 ? 's' : '' ?></div>
                    <div class="details-items">
                        <?php foreach ($details as $d): ?>
                        <div class="detail-item">
                            <div class="detail-item-img">
                                <img src="<?= htmlspecialchars($d['image']) ?>" alt="<?= htmlspecialchars($d['nom']) ?>">
                            </div>
                            <div class="detail-item-nom"><?= htmlspecialchars($d['nom']) ?></div>
                            <div class="detail-item-qty">× <?= $d['quantite'] ?></div>
                            <div class="detail-item-prix"><?= number_format($d['prix_unitaire'] * $d['quantite'], 2) ?> TND</div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</main>

<script>
function toggleDetails(id) {
    const el = document.getElementById('details-' + id);
    el.classList.toggle('open');
}
</script>
</body>
</html>
