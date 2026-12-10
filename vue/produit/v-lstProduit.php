<section class="bandeau-page">
    <h1>Nos plats</h1>
    <p>Des recettes traditionnelles du Vietnam, préparées avec des ingrédients frais.</p>
</section>

<div class="contenu-page">
    <?php if (empty($lstProduit)): ?>
        <p class="text-center">Aucun plat disponible pour le moment.</p>
    <?php else: ?>
        <div class="grille-plats">
            <?php foreach ($lstProduit as $unProduit): ?>
                <a class="plat" href="produit/<?= htmlspecialchars($unProduit['identifiant']) ?>/">
                    <img src="media/image/<?= htmlspecialchars($unProduit['image']) ?>" alt="">
                    <div class="plat__corps">
                        <h2 class="plat__nom"><?= htmlspecialchars($unProduit['nom']) ?></h2>
                        <p class="plat__description"><?= htmlspecialchars(mb_strimwidth($unProduit['description'], 0, 90, '…')) ?></p>
                        <div class="plat__pied">
                            <span class="prix"><?= formaterPrix(prixTTC($unProduit['prix'], $unProduit['taux'])) ?></span>
                            <span class="plat__voir">Voir le plat <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
