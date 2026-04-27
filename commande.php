<?php
require_once 'config.php';

$panier = $_SESSION['panier'] ?? [];

// Panier vide
if (empty($panier)) {
    header('Location: panier.php');
    exit();
}

// Calculer total
$total = 0;
foreach ($panier as $item) {
    $total += $item['prix'] * $item['quantite'];
}

$success = false;
$erreur  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom     = trim($_POST['nom']     ?? '');
    $email   = trim($_POST['email']   ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $tel     = trim($_POST['tel']     ?? '');

    if (!$nom || !$email || !$adresse) {
        $erreur = 'Veuillez remplir tous les champs obligatoires.';
    } else {

        try {
            $pdo->beginTransaction();

            // 1) Insérer la commande
            $stmt = $pdo->prepare("INSERT INTO commandes (total, statut) VALUES (?, 'en_attente')");
            $stmt->execute([$total]);
            $idCommande = $pdo->lastInsertId();

            // 2) Insérer les détails
            $stmtD = $pdo->prepare("INSERT INTO commande_details (id_commande, id_produit, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");

            foreach ($panier as $id => $item) {
                $stmtD->execute([$idCommande, $item['id'], $item['quantite'], $item['prix']]);

                // Réduire le stock
                $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id = ?")
                    ->execute([$item['quantite'], $item['id']]);
            }

            $pdo->commit();

            // Vider le panier
            $_SESSION['panier'] = [];
            $success = true;

        } catch (Exception $e) {
            $pdo->rollBack();
            $erreur = 'Erreur lors de la commande. Veuillez réessayer.';
        }
    }
}

$nbPanier = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velora — Valider la commande</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --creme:     #f5f0e8;
            --creme-3:   #e0d8cc;
            --gold:      #b8954a;
            --gold-dark: #8c6e30;
            --noir:      #1a1410;
            --gris:      #7a6e64;
            --blanc:     #fdfaf5;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Jost', sans-serif;
            background: var(--blanc);
            color: var(--noir);
            min-height: 100vh;
        }

        header {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            background: rgba(253,250,245,0.97);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--creme-3);
        }

        nav {
            max-width: 1300px;
            margin: 0 auto;
            padding: 1.1rem 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-links { display: flex; gap: 2.5rem; list-style: none; }
        .nav-links a { text-decoration: none; color: var(--gris); font-size: 0.72rem; letter-spacing: 0.18em; text-transform: uppercase; transition: color 0.3s; }
        .nav-links a:hover { color: var(--gold); }

        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.9rem;
            font-weight: 300;
            letter-spacing: 0.4em;
            color: var(--noir);
            text-decoration: none;
            text-transform: uppercase;
            display: flex;
            flex-direction: column;
            align-items: center;
            line-height: 1;
        }

        .logo-diamond { color: var(--gold); font-size: 1rem; margin-bottom: 0.15rem; }

        .page {
            max-width: 800px;
            margin: 0 auto;
            padding: 7rem 2.5rem 5rem;
        }

        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            font-weight: 300;
            margin-bottom: 0.5rem;
        }

        .page-title em { font-style: italic; color: var(--gold); }
        .gold-line { width: 50px; height: 1px; background: var(--gold); margin: 1rem 0 2.5rem; }

        /* SUCCESS */
        .success-box {
            background: white;
            border: 1px solid var(--creme-3);
            border-top: 4px solid var(--gold);
            padding: 3rem;
            text-align: center;
        }

        .success-icon { font-size: 4rem; margin-bottom: 1.5rem; }

        .success-box h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 300;
            color: var(--noir);
            margin-bottom: 1rem;
        }

        .success-box p { color: var(--gris); font-size: 0.82rem; line-height: 1.8; margin-bottom: 2rem; }

        /* FORM */
        .commande-layout {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 2rem;
            align-items: start;
        }

        .form-box {
            background: white;
            border: 1px solid var(--creme-3);
            padding: 2rem;
        }

        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            font-weight: 300;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--creme-3);
        }

        .form-group { margin-bottom: 1.2rem; }

        label {
            display: block;
            font-size: 0.65rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--gris);
            margin-bottom: 0.4rem;
            font-weight: 500;
        }

        label span { color: var(--gold); }

        input, textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--creme-3);
            background: var(--blanc);
            font-family: 'Jost', sans-serif;
            font-size: 0.82rem;
            color: var(--noir);
            transition: border-color 0.3s;
            outline: none;
        }

        input:focus, textarea:focus { border-color: var(--gold); }

        textarea { resize: vertical; min-height: 80px; }

        .erreur {
            background: #fff5f5;
            border: 1px solid #ffcccc;
            color: #c0392b;
            padding: 0.8rem 1rem;
            font-size: 0.78rem;
            margin-bottom: 1.5rem;
            border-radius: 2px;
        }

        .resume-box {
            background: white;
            border: 1px solid var(--creme-3);
            padding: 1.5rem;
            position: sticky;
            top: 90px;
        }

        .resume-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-weight: 300;
            margin-bottom: 1rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid var(--creme-3);
        }

        .resume-item {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: var(--gris);
            margin-bottom: 0.5rem;
        }

        .resume-total {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--creme-3);
            font-weight: 500;
        }

        .resume-total span:last-child {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            color: var(--gold);
        }

        .btn-commander {
            display: block;
            width: 100%;
            background: var(--gold);
            color: white;
            text-align: center;
            padding: 1rem;
            border: none;
            font-family: 'Jost', sans-serif;
            font-size: 0.72rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            font-weight: 500;
            margin-top: 1.5rem;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-commander:hover { background: var(--gold-dark); }

        .btn-retour {
            display: inline-block;
            color: var(--gris);
            text-decoration: none;
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            margin-top: 1rem;
            transition: color 0.3s;
        }

        .btn-retour:hover { color: var(--gold); }

        footer {
            background: var(--creme);
            border-top: 1px solid var(--creme-3);
            padding: 2rem;
            text-align: center;
            font-size: 0.65rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--gris);
            margin-top: 4rem;
        }
    </style>
</head>
<body>


<header>
    <nav>
        <ul class="nav-links">
            <li><a href="index.php">Accueil</a></li>
            <li><a href="panier.php">← Panier</a></li>
        </ul>
        <a href="index.php" class="logo">
            <span class="logo-diamond">◆</span>
            VELORA
        </a>
        <div style="width:150px;"></div>
    </nav>
</header>

<div class="page">
    <h1 class="page-title">Valider la <em>Commande</em></h1>
    <div class="gold-line"></div>

    <?php if ($success): ?>
        <div class="success-box">
            <div class="success-icon">✅</div>
            <h2>Commande confirmée !</h2>
            <p>
                Merci pour votre commande.<br>
                Nous vous contacterons bientôt pour confirmer la livraison.
            </p>
            <a href="index.php" style="background:var(--gold);color:white;padding:0.85rem 2.5rem;text-decoration:none;font-size:0.72rem;letter-spacing:0.2em;text-transform:uppercase;font-weight:500;display:inline-block;">
                Continuer mes achats
            </a>
        </div>

    <?php else: ?>
        <!-- FORMULAIRE -->
        <?php if ($erreur): ?>
            <div class="erreur">⚠ <?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <div class="commande-layout">
            <form method="POST" class="form-box">
                <div class="form-title">Vos informations</div>

                <div class="form-group">
                    <label>Nom complet <span>*</span></label>
                    <input type="text" name="nom" required placeholder="Votre nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Email <span>*</span></label>
                    <input type="email" name="email" required placeholder="votre@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="tel" name="tel" placeholder="+216 XX XXX XXX" value="<?= htmlspecialchars($_POST['tel'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Adresse de livraison <span>*</span></label>
                    <textarea name="adresse" required placeholder="Votre adresse complète..."><?= htmlspecialchars($_POST['adresse'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn-commander">✓ Confirmer la commande</button>
                <a href="panier.php" class="btn-retour">← Retour au panier</a>
            </form>

            <!-- RÉSUMÉ -->
            <div class="resume-box">
                <div class="resume-title">Résumé</div>

                <?php foreach ($panier as $item): ?>
                <div class="resume-item">
                    <span><?= htmlspecialchars($item['nom']) ?> × <?= $item['quantite'] ?></span>
                    <span><?= number_format($item['prix'] * $item['quantite'], 2) ?> TND</span>
                </div>
                <?php endforeach; ?>

                <div class="resume-total">
                    <span>Total</span>
                    <span><?= number_format($total, 2) ?> TND</span>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<footer>VELORA — Accessoires de luxe · Tunisie 2026</footer>

</body>
</html>
