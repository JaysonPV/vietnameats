<?php
$libellesChamps = array(
    'nom' => 'Nom', 'prenom' => 'Prénom', 'email' => 'E-mail', 'telephone' => 'Téléphone',
    'adresse' => 'Adresse', 'complement' => 'Complément d’adresse', 'code_postal' => 'Code postal', 'ville' => 'Ville',
);
$typesChamps = array('email' => 'email', 'telephone' => 'tel');
$champsLarges = array('adresse', 'complement');

$afficherChamps = function ($suffixe, $estRequis) use ($libellesChamps, $typesChamps, $champsLarges, $valeurs, $erreurs) {
    foreach ($libellesChamps as $champ => $libelle):
        $nom = $champ . $suffixe;
        $classes = 'champ' . (in_array($champ, $champsLarges, true) ? ' champ--large' : '') . (isset($erreurs[$nom]) ? ' champ--erreur' : '');
        $requis = $estRequis && !in_array($champ, CHAMPS_FACULTATIFS, true); ?>
        <div class="<?= $classes ?>">
            <label for="<?= $nom ?>"><?= $libelle ?><?= $requis ? ' *' : '' ?></label>
            <input id="<?= $nom ?>" name="<?= $nom ?>" type="<?= $typesChamps[$champ] ?? 'text' ?>"
                   value="<?= htmlspecialchars($valeurs[$nom] ?? '') ?>"<?= $requis ? ' required' : '' ?>>
            <?php if (isset($erreurs[$nom])): ?>
                <span class="champ__erreur"><?= $erreurs[$nom] ?></span>
            <?php endif; ?>
        </div>
    <?php endforeach;
};
?>
<section class="bandeau-page">
    <h1>Finaliser ma commande</h1>
</section>

<div class="contenu-page">
    <?php if (!empty($erreurs)): ?>
        <p class="message message--erreur" role="alert">Certains champs sont à corriger.</p>
    <?php endif; ?>

    <div class="panier">
        <form class="formulaire-commande" method="post" novalidate>
            <fieldset>
                <legend>Adresse de facturation</legend>
                <div class="champs"><?php $afficherChamps('', true); ?></div>
            </fieldset>

            <label class="case-livraison">
                <input type="checkbox" name="livraison_differente" id="livraison_differente"<?= $livraisonDifferente ? ' checked' : '' ?>>
                Livrer à une autre adresse
            </label>
            <fieldset id="adresse-livraison"<?= $livraisonDifferente ? '' : ' hidden' ?>>
                <legend>Adresse de livraison</legend>
                <div class="champs"><?php $afficherChamps('_livraison', false); ?></div>
            </fieldset>

            <button class="bouton bouton--rouge" type="submit">Continuer vers le paiement <i class="fas fa-lock"></i></button>
        </form>

        <aside class="recapitulatif">
            <h2>Ma commande</h2>
            <?php foreach ($lstProduitPanier as $uneLigne): ?>
                <div class="recapitulatif__ligne">
                    <span><?= (int) $uneLigne['quantite'] ?> × <?= htmlspecialchars($uneLigne['nom']) ?></span>
                    <span><?= formaterPrix(prixTTC($uneLigne['prix'], $uneLigne['taux']) * $uneLigne['quantite']) ?></span>
                </div>
            <?php endforeach; ?>
            <div class="recapitulatif__total"><span>Total TTC</span><span><?= formaterPrix($totalTTC) ?></span></div>
            <a class="bouton bouton--discret" href="panier/"><i class="fas fa-arrow-left"></i> Modifier mon panier</a>
        </aside>
    </div>
</div>

<script>
    document.getElementById('livraison_differente').addEventListener('change', (evenement) => {
        document.getElementById('adresse-livraison').hidden = !evenement.target.checked;
    });
</script>
