<section class="bandeau-page">
    <h1>Actualités</h1>
</section>

<div class="contenu-page">
    <?php if (!$monActu): ?>
        <p class="text-center">Cette actualité n’existe pas ou n’est plus en ligne.</p>
    <?php else: ?>
        <article class="actualite">
            <?php if ($monActu['image']): ?>
                <img src="media/image/<?= htmlspecialchars($monActu['image']) ?>" alt="">
            <?php endif; ?>
            <p class="actualite__date">Publiée le <?= date('d/m/Y', strtotime($monActu['date_creation'])) ?></p>
            <h2 class="titre-section"><?= htmlspecialchars($monActu['titre']) ?></h2>
            <p><?= nl2br(htmlspecialchars($monActu['description'])) ?></p>
        </article>
    <?php endif; ?>
    <p class="text-center mt-4"><a class="bouton bouton--jaune" href="actualite/">Toutes les actualités</a></p>
</div>
