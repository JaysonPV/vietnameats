<div class="container my-5">
    <h1 class="text-center mb-4">Actualités</h1>
    <div class="row">
        <?php if (empty($lstActu)): ?>
            <p class="text-center">Aucune actualité pour le moment.</p>
        <?php else: ?>
            <?php foreach($lstActu as $uneActu): ?>
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <img src="media/image/<?= $uneActu['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($uneActu['titre']) ?>" style="height: 225px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($uneActu['titre']) ?></h5>
                            <p class="card-text"><?= substr(htmlspecialchars($uneActu['description']), 0, 100) ?>...</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <a href="actualite/<?= $uneActu['id'] ?>" class="btn btn-primary btn-sm">Consulter</a>
                                <small class="text-muted"><?= date("d M Y", strtotime($uneActu['date_creation'])) ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>


<style>
    :root {
        --primary-yellow: #FFD700;
        --primary-green: #228B22;
        --primary-red: #FF4500;
        --primary-white: #FFFFFF;
        --primary-black: #2F4F4F;
        --secondary-gray: #E0E0E0;
        --primary-gray: #B0B0B0;
    }

    body {
        font-family: 'Arial', sans-serif;
        color: var(--primary-black);
        background-color: var(--primary-white);
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    h1 {
        color: var(--primary-green);
    }

    .card {
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .card-img-top {
        border-top-left-radius: 5px;
        border-top-right-radius: 5px;
    }

    .card-title {
        font-size: 1.25em;
        color: var(--primary-red);
    }

    .card-text {
        color: var(--primary-black);
    }

    .btn-primary {
        background-color: var(--primary-yellow);
        color: var(--primary-black);
        border: none;
        transition: background-color 0.3s;
    }

    .btn-primary:hover {
        background-color: var(--primary-green);
        color: var(--primary-white);
    }

    .text-muted {
        color: var(--primary-gray) !important;
    }

    .mb-4 {
        margin-bottom: 1.5rem !important;
    }
</style>
