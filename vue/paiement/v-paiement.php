<section class="bandeau-page">
    <h1>Paiement</h1>
    <p>Commande n° <?= htmlspecialchars(referencePaiement($commande['id'])) ?></p>
</section>

<div class="contenu-page">
    <div class="panier">
        <div>
            <h2 class="titre-section">Livraison</h2>
            <p class="adresse-livraison">
                <?= htmlspecialchars($commande['prenom_livraison'] . ' ' . $commande['nom_livraison']) ?><br>
                <?= htmlspecialchars($commande['adresse_livraison']) ?><br>
                <?php if ($commande['complement_livraison'] !== ''): ?>
                    <?= htmlspecialchars($commande['complement_livraison']) ?><br>
                <?php endif; ?>
                <?= htmlspecialchars($commande['code_postal_livraison'] . ' ' . $commande['ville_livraison']) ?><br>
                <?= htmlspecialchars($commande['telephone_livraison']) ?>
            </p>

            <div class="paiement-securise">
                <i class="fas fa-shield-halved fa-2x"></i>
                <p class="mb-0">Vous allez être redirigé vers la plateforme de paiement sécurisée du Crédit Agricole.
                    Vos coordonnées bancaires ne transitent jamais par notre site.</p>
            </div>
        </div>

        <aside class="recapitulatif">
            <h2>Ma commande</h2>
            <?php foreach ($lstLigne as $uneLigne): ?>
                <div class="recapitulatif__ligne">
                    <span><?= (int) $uneLigne['quantite'] ?> × <?= htmlspecialchars($uneLigne['nom']) ?></span>
                    <span><?= formaterPrix(prixTTC($uneLigne['prix'], $uneLigne['taux']) * $uneLigne['quantite']) ?></span>
                </div>
            <?php endforeach; ?>
            <div class="recapitulatif__total"><span>À payer</span><span><?= formaterPrix($totalTTC) ?></span></div>
            <form method="post" action="<?= htmlspecialchars($urlPlateforme) ?>">
                <?php foreach ($champsPaiement as $nom => $valeur): ?>
                    <input type="hidden" name="<?= $nom ?>" value="<?= htmlspecialchars($valeur) ?>">
                <?php endforeach; ?>
                <button class="bouton bouton--rouge" type="submit"><i class="fas fa-lock"></i> Payer <?= formaterPrix($totalTTC) ?></button>
            </form>
        </aside>
    </div>
</div>
