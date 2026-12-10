<?php
// Le tunnel de commande reste rattaché à la rubrique Panier.
const RUBRIQUE_DES_PAGES = array('commander' => 'panier', 'paiement' => 'panier');
$liensNavigation = array(
    'accueil' => array('/', 'Accueil'),
    'actualite' => array('actualite/', 'Actualités'),
    'produit' => array('produit/', 'Produits'),
    'panier' => array('panier/', 'Panier'),
);
$pageCourante = $_GET['page'] ?? 'accueil';
$rubriqueCourante = RUBRIQUE_DES_PAGES[$pageCourante] ?? $pageCourante;
$panierCourant = verifierPanier($_SESSION['idClient']);
$nombrePlatsPanier = $panierCourant ? array_sum(array_column(lignesDuPanier($panierCourant['id']), 'quantite')) : 0;
?>
<header>
    <div class="container border-bottom">
        <div class="d-flex flex-wrap justify-content-between align-items-center py-3 mb-4">
            <a class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none" href="/">
                <img id="logo" src="/media/image/logo.png" alt="logo">
            </a>

            <ul class="nav nav-pills">
                <?php foreach ($liensNavigation as $rubrique => [$lien, $libelle]): ?>
                    <li class="nav-item">
                        <a href="<?= $lien ?>" class="nav-link<?= $rubrique === $rubriqueCourante ? ' active' : '' ?>"<?= $rubrique === $rubriqueCourante ? ' aria-current="page"' : '' ?>>
                            <?= $libelle ?>
                            <?php if ($rubrique === 'panier' && $nombrePlatsPanier > 0): ?>
                                <span class="badge-panier"><?= $nombrePlatsPanier ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</header>

<style>
    :root {
        --primary-yellow: #FFD700;
        --primary-green: #228B22;
        --primary-red: #FF4500;
        --primary-white: #FFFFFF;
        --primary-black: #2F4F4F;
        --secondary-gray: #E0E0E0;
    }

    body {
        font-family: 'Arial', sans-serif;
        color: var(--primary-black);
        background-color: var(--primary-white);
        margin: 0;
        padding: 0;
    }

    header .container {
        background-color: var(--primary-white);
        padding: 10px 20px;
        border-bottom: 3px solid var(--primary-green);
    }

    header .nav-pills .nav-link {
        color: var(--primary-black);
        font-weight: bold;
        margin: 0 10px;
        padding: 10px 15px;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    header .nav-pills .nav-link:hover {
        background-color: var(--primary-green);
        color: var(--primary-white);
        border-radius: 5px;
    }

    header .nav-pills .nav-link.active {
        background-color: var(--primary-red);
        color: var(--primary-white);
        border-radius: 5px;
    }

    .badge-panier {
        display: inline-block;
        min-width: 22px;
        margin-left: 4px;
        padding: 1px 6px;
        border-radius: 11px;
        background-color: var(--primary-yellow);
        color: var(--primary-black);
        font-size: 0.8em;
        text-align: center;
    }

    #logo {
        max-width: 150px;
        height: auto;
    }

    header .d-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    @media (max-width: 768px) {
        header .d-flex {
            flex-direction: column;
        }

        header .nav-pills {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            width: 100%;
        }

        header .nav-pills .nav-item {
            margin-bottom: 5px;
        }
    }

</style>

<main>

