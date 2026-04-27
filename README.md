## **🛍️ velora-accessories**

###### **📌 Description**



Velora\_accessories est un site web e-commerce dédié à la vente d’accessoires.

Il permet aux utilisateurs de consulter les produits, ajouter des articles au panier et passer des commandes en ligne.





## 🚀 Fonctionnalités

### 🛍️ Côté Client

* Catalogue de produits filtrable par **genre** (Homme / Femme) et **catégorie** (collier, bracelet, bague, montre…)
* Page de détail produit
* **Panier** géré en session PHP
* Passage de commande avec récapitulatif

### 🔧 Côté Admin (`admin.php`)

* Ajouter / Modifier / Supprimer des produits
* Gestion des images produits (upload)
* Visualisation des commandes
* Vider le panier / gérer les stocks

\---

## 🗂️ Structure du Projet

```
Velora/
├── index.php              # Page d'accueil — catalogue produits
├── produit-detail.php     # Page détail d'un produit
├── panier.php             # Panier (session)
├── commande.php           # Validation de commande
├── admin.php              # Interface d'administration
├── ajouter.php            # Ajouter un produit (admin)
├── modifier.php           # Modifier un produit (admin)
├── supprimer.php          # Supprimer un produit (admin)
├── vider.php              # Vider le panier
├── config.php             # Connexion PDO à la base de données
├── style.css              # Feuille de style principale
└── uploads/
    └── produits/          # Images des produits
```

\---

## 🗄️ Base de Données

**Nom de la base :** `velora`

### Tables

|**Table**|**Description**|
|-|-|
|`produits`|Catalogue des bijoux (nom, prix, stock, catégorie, genre, image)|
|`commandes`|Commandes passées (date, total, statut)|
|`commande\_details`|Détail des produits par commande (quantité, prix unitaire)|

### Statuts de commande

* `en\_attente` — en cours
* `confirme` — confirmée
* `livre` — livrée
* `annule` — annulée

\---

## 

## 💻 Lancement du projet

Installer un serveur local (XAMPP / WAMP )



Importer velora.sql dans phpMyAdmin



Placer le projet dans htdocs (ou le dossier configuré)



Configurer la base dans config.php

```php
   $host   = 'localhost';
   $dbname = 'velora';
   $user   = 'root';
   $pass   = '';



Accéder à http://localhost/Velora/index.php

#### **🛠️ Technologies Utilisées**



|Technologie|Usage|
|-|-|
|PHP 8+|Backend, logique métier|
|MySQL|Base de données|
|PDO|Connexion sécurisée à la BDD|
|HTML / CSS|Interface utilisateur|
|Sessions PHP|Gestion du panier|



