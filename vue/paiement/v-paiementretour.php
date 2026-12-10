<div class="contenu-page">
    <section class="retour <?= $retour['classe'] ?>">
        <i class="fas <?= $retour['icone'] ?>" aria-hidden="true"></i>
        <h1><?= $retour['titre'] ?></h1>
        <p><?= $retour['message'] ?></p>
        <?php if ($reference !== null): ?>
            <p class="retour__reference">Commande n° <?= htmlspecialchars($reference) ?></p>
        <?php endif; ?>
        <a class="bouton bouton--jaune" href="<?= $retour['lien']['href'] ?>"><?= $retour['lien']['libelle'] ?></a>
    </section>
</div>
