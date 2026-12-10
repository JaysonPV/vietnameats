<section class="bandeau-page">
    <h1>Mon panier</h1>
</section>

<div class="contenu-page">
    <?php if (empty($lstProduitPanier)): ?>
        <div class="panier-vide">
            <p>Votre panier est vide.</p>
            <a class="bouton bouton--rouge" href="produit/">Découvrir nos plats</a>
        </div>
    <?php else: ?>
        <div class="panier">
            <div>
                <?php foreach ($lstProduitPanier as $uneLigne): ?>
                    <?php $prixUnitaire = prixTTC($uneLigne['prix'], $uneLigne['taux']); ?>
                    <div class="ligne-panier">
                        <img src="media/image/<?= htmlspecialchars($uneLigne['image']) ?>" alt="">
                        <div>
                            <p class="ligne-panier__nom"><?= htmlspecialchars($uneLigne['nom']) ?></p>
                            <span><?= formaterPrix($prixUnitaire) ?> l’unité</span>
                        </div>
                        <div class="quantite">
                            <form method="post">
                                <input type="hidden" name="id_produit" value="<?= (int) $uneLigne['id'] ?>">
                                <button class="quantite__bouton" name="action" value="moins" aria-label="Retirer un <?= htmlspecialchars($uneLigne['nom']) ?>">−</button>
                            </form>
                            <span class="quantite__valeur"><?= (int) $uneLigne['quantite'] ?></span>
                            <form method="post">
                                <input type="hidden" name="id_produit" value="<?= (int) $uneLigne['id'] ?>">
                                <button class="quantite__bouton" name="action" value="plus" aria-label="Ajouter un <?= htmlspecialchars($uneLigne['nom']) ?>">+</button>
                            </form>
                        </div>
                        <div class="text-end">
                            <span class="prix"><?= formaterPrix($prixUnitaire * $uneLigne['quantite']) ?></span>
                            <form method="post">
                                <input type="hidden" name="id_produit" value="<?= (int) $uneLigne['id'] ?>">
                                <button class="bouton bouton--discret" name="action" value="supprimer"><i class="fas fa-trash"></i> Retirer</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <aside class="recapitulatif">
                <h2>Récapitulatif</h2>
                <div class="recapitulatif__ligne"><span>Plats</span><span><?= array_sum(array_column($lstProduitPanier, 'quantite')) ?></span></div>
                <div class="recapitulatif__total"><span>Total TTC</span><span><?= formaterPrix($totalTTC) ?></span></div>
                <a class="bouton bouton--rouge" href="commander/">Commander <i class="fas fa-arrow-right"></i></a>
            </aside>
        </div>
    <?php endif; ?>
</div>
