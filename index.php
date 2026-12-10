<?php
declare(strict_types=1);
$page = 'accueil';
$titre = 'Accueil';
require_once __DIR__ . '/shared/header.php';
?>
<main>
    <section class="hero">
        <div class="hero-content">
            <span class="eyebrow">VOTRE SANTÉ, NOTRE PRIORITÉ</span>
            <h1>Des soins attentifs,<br><span>à chaque étape de votre vie.</span></h1>
            <p>Bienvenue à Hôpital Santé Plus, un établissement de santé fictif conçu autour de l'écoute, de la prévention et de la qualité des soins.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="contact.php">Prendre un rendez-vous</a>
                <a class="btn btn-outline" href="services.php">Découvrir nos services</a>
            </div>
            <div class="hero-note"><span class="status-dot"></span> Une équipe à votre écoute</div>
        </div>
        <div class="hero-visual">
            <div class="visual-card">
                <div class="cross-mark">+</div>
                <div class="visual-caption"><strong>Hôpital Santé Plus</strong><span>La santé au cœur de nos actions</span></div>
            </div>
            <div class="floating-card"><span class="floating-icon">✚</span><div><strong>Une prise en charge humaine</strong><small>Écoute · Respect · Prévention</small></div></div>
        </div>
    </section>

    <section class="trust-strip">
        <div><strong>01</strong><span>Accueil et orientation</span></div>
        <div><strong>02</strong><span>Prévention et suivi</span></div>
        <div><strong>03</strong><span>Accompagnement du patient</span></div>
    </section>

    <section class="section">
        <div class="section-heading">
            <div><span class="eyebrow">QUI SOMMES-NOUS ?</span><h2>Un établissement pensé<br>autour de vous.</h2></div>
            <p>Notre approche place la personne au centre de chaque démarche. Nous souhaitons rendre l'information médicale plus accessible et faciliter l'orientation des patients.</p>
        </div>
        <div class="feature-grid">
            <article class="feature-card"><span class="feature-number">01</span><div class="feature-icon">♡</div><h3>Une approche humaine</h3><p>Écouter, informer et accompagner chaque patient avec respect et considération.</p></article>
            <article class="feature-card"><span class="feature-number">02</span><div class="feature-icon">✚</div><h3>Des services diversifiés</h3><p>Une présentation claire des différents services et des possibilités de prise en charge.</p></article>
            <article class="feature-card"><span class="feature-number">03</span><div class="feature-icon">⌖</div><h3>Une orientation simple</h3><p>Des informations utiles pour contacter l'établissement et demander un rendez-vous.</p></article>
        </div>
    </section>

    <section class="cta-band">
        <div><span class="eyebrow">BESOIN D'INFORMATIONS ?</span><h2>Nous sommes là pour vous orienter.</h2><p>Envoyez-nous une demande à l'aide de notre formulaire de contact.</p></div>
        <a class="btn btn-light" href="contact.php">Nous contacter <span>→</span></a>
    </section>
</main>
<?php require_once __DIR__ . '/shared/footer.php'; ?>
