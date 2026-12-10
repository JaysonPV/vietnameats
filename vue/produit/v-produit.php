<?php
$messagePanier = $_SESSION['messagePanier'] ?? null;
unset($_SESSION['messagePanier']);
?>
<div class="contenu-page">
    <p><a class="bouton bouton--discret" href="produit/"><i class="fas fa-arrow-left"></i> Tous les plats</a></p>

    <?php if (!$monProduit): ?>
        <p class="text-center">Ce plat n’existe pas ou n’est plus à la carte.</p>
    <?php else: ?>
        <?php if ($messagePanier): ?>
            <p class="message message--succes" role="status">
                <i class="fas fa-check"></i> <?= htmlspecialchars($messagePanier) ?>
                <a href="panier/">Voir mon panier</a>
            </p>
        <?php endif; ?>
        <?php if ($erreur): ?>
            <p class="message message--erreur" role="alert"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <article class="fiche-plat">
            <img class="fiche-plat__image" src="media/image/<?= htmlspecialchars($monProduit['image']) ?>" alt="<?= htmlspecialchars($monProduit['nom']) ?>">
            <div>
                <span class="fiche-plat__categorie"><?= htmlspecialchars($monProduit['categorie']) ?></span>
                <h1><?= htmlspecialchars($monProduit['nom']) ?></h1>
                <p><?= htmlspecialchars($monProduit['description']) ?></p>
                <p class="fiche-plat__prix prix"><?= formaterPrix(prixTTC($monProduit['prix'], $monProduit['taux'])) ?> <small>TTC</small></p>
                <?php if ($monProduit['stock'] > 0): ?>
                    <p class="fiche-plat__stock"><i class="fas fa-check"></i> Disponible</p>
                    <form class="ajout-panier" method="post">
                        <div>
                            <label for="quantite">Quantité</label>
                            <input id="quantite" name="quantite" type="number" min="1" max="<?= (int) $monProduit['stock'] ?>" value="1" required>
                        </div>
                        <button class="bouton bouton--rouge" type="submit"><i class="fas fa-basket-shopping"></i> Ajouter au panier</button>
                    </form>
                <?php else: ?>
                    <p class="message message--erreur">Plat épuisé pour aujourd’hui.</p>
                <?php endif; ?>
            </div>
        </article>
    <?php endif; ?>
</div>
