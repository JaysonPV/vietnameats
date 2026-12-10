<?php
global $bdd;
$request = $bdd->query("SELECT * FROM actualite ORDER BY date_creation DESC LIMIT 3");
$lstActu = $request->fetchAll();
?>

<section id="welcome">
    <div class="container">
        <h1>Bienvenue chez VietnamEats</h1>
        <p>Goût authentique, voyage culinaire ! Découvrez nos délicieux plats vietnamiens préparés avec des ingrédients frais et de qualité.</p>
        <a href="produit/">
            <button class="btn-primary">Commander maintenant</button>
        </a>
    </div>
</section>

<?php
$request = $bdd->query("SELECT * FROM produit WHERE statut = 1");
$lstProduit = $request->fetchAll();
if (isset($lstProduit) && is_array($lstProduit)): ?>
    <section id="dishes">
        <div class="container">
            <div class="row">
                <div class="col-md-6 order-md-1">
                    <div id="actualitesMenu" class="list-group">
                        <h4>Actualités</h4>
                        <?php if (isset($lstActu) && is_array($lstActu)): ?>
                            <?php foreach ($lstActu as $uneActu): ?>
                                <div class="menu-item-wrapper">
                                    <a href="actualite/<?= $uneActu['id'] ?>" class="list-group-item list-group-item-action">
                                        <?= htmlspecialchars($uneActu['titre']) ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Aucune actualité disponible pour le moment.</p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6 order-md-2">
                    <h2>Nos Plats Phares</h2>
                    <div id="dishesCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                        <div class="carousel-inner">
                            <?php $isActive = true; ?>
                            <?php foreach (array_chunk($lstProduit, 3) as $produitsGroupe): ?>
                                <div class="carousel-item <?= $isActive ? 'active' : '' ?>">
                                    <?php $isActive = false; ?>
                                    <div class="row">
                                        <?php foreach ($produitsGroupe as $produit): ?>
                                            <div class="col-md-4 col-sm-6 col-12 mb-3">
                                                <a href="produit/<?= $produit['identifiant'] ?>" class="card-link">
                                                    <div class="card h-100">
                                                        <img src="../media/image/<?= $produit['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($produit['nom']) ?>" style="height: 200px; object-fit: cover;">
                                                        <div class="card-body">
                                                            <h5 class="card-title"><?= htmlspecialchars($produit['nom']) ?></h5>
                                                            <p class="card-text"><?= substr(htmlspecialchars($produit['description']),0,100) ?>...</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#dishesCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#dishesCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php else: ?>
    <p>Aucun produit disponible pour le moment.</p>
<?php endif; ?>

<section id="story" class="bg-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="text-success">Notre Histoire</h2>
                <p>Chez VietnamEats, nous sommes passionnés par la cuisine vietnamienne. Notre mission est de vous faire découvrir les saveurs authentiques du Vietnam, en utilisant des recettes traditionnelles et des ingrédients de qualité.</p>
                <a href="produit/">
                    <button class="btn-secondary">En savoir plus</button>
                </a>
            </div>
            <div class="col-md-6">
                <img src="../media/image/restaurant.jpeg" alt="Notre Histoire" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>

<section id="contact">
    <div class="container">
        <h2>Contactez-nous</h2>
        <div class="row">
            <div class="col-md-6 contact-item text-md-left">
                <div class="icon-wrapper">
                    <i class="fas fa-map-marker-alt fa-2x"></i>
                </div>
                <h3>Informations de Contact</h3>
                <p><i class="fas fa-map-marker-alt"></i><strong>Adresse :</strong> 123 Rue de la Cuisine, Hanoï, Vietnam</p>
                <p><i class="fas fa-phone"></i><strong>Téléphone :</strong> +84 123 456 789</p>
                <p><i class="fas fa-envelope"></i><strong>Email :</strong> <a href="mailto:contactvietnameats@gmail.com">contactvietnameats@gmail.com</a></p>
            </div>
            <div class="col-md-6 contact-item">
                <div class="icon-wrapper">
                    <i class="fas fa-envelope fa-2x"></i>
                </div>
                <h3>Envoyez-nous un Email</h3>
                <p>Pour nous envoyer un email directement, cliquez ci-dessous.</p>
                <a href="mailto:contactvietnameats@gmail.com?subject=Contact%20VietnamEats&body=Bonjour%20VietnamEats," class="btn-trois">Envoyer un Email</a>
            </div>
        </div>
    </div>
</section>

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

    .container {
        width: 80%;
        margin: 0 auto;
        padding: 20px;
    }

    #welcome {
        text-align: center;
        background-color: var(--primary-yellow);
        padding: 50px 0;
    }

    #welcome h1 {
        font-size: 2.5em;
        color: var(--primary-black);
    }

    #welcome p {
        font-size: 1.2em;
        margin: 20px 0;
    }

    .btn-primary {
        background-color: var(--primary-red);
        color: var(--primary-white);
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1em;
    }

    .btn-primary:hover {
        background-color: var(--primary-green);
    }

    #dishes {
        background-color: var(--primary-white);
        padding: 50px 0;
    }

    #dishes h2 {
        text-align: center;
        font-size: 2em;
        color: var(--primary-green);
        margin-bottom: 40px;
    }

    #dishesCarousel {
        max-width: 800px;
        margin: 0 auto;
    }

    .card-title{
        font-weight: bold;
    }

    .carousel-item {
        position: relative;
        text-align: center;
    }

    .card-link {
        text-decoration: none;
        color: inherit;
    }

    .card-link:hover .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .card-link .card {
        transition: box-shadow 0.3s;
    }

    .card {
        margin: 0 10px;
        width: 10em;
        height: 225px;
        display: flex;
        flex-direction: column;
    }

    .card img {
        height: 150px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .card-body {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .carousel-control-prev,
    .carousel-control-next {
        width: 50px;
        height: 50px;
        margin: auto;
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        opacity: 0.5;
    }

    .carousel-control-prev:hover,
    .carousel-control-next:hover {
        opacity: 1;
    }

    #actualitesMenu {
        display: block;
        margin-bottom: 20px;
        text-align: left;
    }

    #actualitesMenu h4 {
        font-size: 1.5em;
        color: var(--primary-green);
        margin-bottom: 20px;
    }

    #actualitesMenu .list-group-item {
        display: inline-block;
        width: 100%;
        max-width: 400px;
        padding: 10px 15px;
        margin-bottom: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        transition: background-color 0.3s, color 0.3s;
    }

    #actualitesMenu .list-group-item-action {
        font-size: 1.1em;
        color: var(--primary-black);
    }

    #actualitesMenu .list-group-item-action:hover {
        background-color: var(--primary-red);
        color: var(--primary-white);
    }

    .menu-item-wrapper {
        display: block;
    }

    .menu-item-wrapper a {
        display: block;
        width: 100%;
        max-width: 400px;
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
        transition: background-color 0.3s, color 0.3s;
        margin-bottom: 10px;
    }


    .menu-item-wrapper a:hover {
        background-color: var(--primary-red);
        color: var(--primary-white);
    }


    #story {
        background-color: var(--primary-white);
        padding: 50px 0;
    }

    #story h2 {
        font-size: 2em;
        color: var(--primary-green);
        margin-bottom: 20px;
    }

    #story p {
        font-size: 1.2em;
        margin-bottom: 20px;
    }

    #story img {
        max-width: 100%;
        border-radius: 10px;
    }

    .btn-secondary {
        background-color: var(--primary-yellow);
        color: var(--primary-black);
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1em;
    }

    .btn-secondary:hover {
        background-color: var(--primary-green);
    }

    #contact {
        background-color: var(--primary-white);
        padding: 50px 0;
        border-top: 2px solid var(--secondary-gray);
    }

    #contact h2 {
        text-align: center;
        font-size: 2.5em;
        color: var(--primary-red);
        margin-bottom: 40px;
    }

    .contact-item {
        text-align: center;
        margin-bottom: 30px;
    }

    .contact-item h3 {
        font-size: 1.8em;
        color: var(--primary-green);
        margin-bottom: 20px;
    }

    .contact-item p {
        font-size: 1.2em;
        color: var(--primary-black);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
    }

    .contact-item p i {
        margin-right: 10px;
        text-align: center;
    }

    .contact-item a {
        color: var(--primary-red);
        text-decoration: none;
    }

    .contact-item a:hover {
        text-decoration: underline;
    }

    .btn-trois {
        background-color: var(--primary-red);
        color: var(--primary-white) !important;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1.2em;
        transition: background-color 0.3s;
        display: inline-block;
        margin-top: 20px;
    }

    .btn-trois:hover {
        background-color: var(--primary-green);
        text-decoration: none !important;
    }

    .icon-wrapper {
        background-color: var(--primary-yellow);
        padding: 15px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        width: 60px;
        height: 60px;
    }

    .contact-item p, .contact-item a {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
</style>
