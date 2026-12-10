<?php
$page = 'services';
$titre = 'Services';
require_once __DIR__ . '/shared/header.php';
$services =[
 ['01','✚','Médecine générale','Consultations générales, première évaluation et orientation vers le service adapté.'],
 ['02','♡','Pédiatrie','Suivi de santé et accompagnement des enfants selon les besoins de leur âge.'],
 ['03','✿','Maternité','Information et accompagnement autour de la santé maternelle et du suivi prénatal.'],
 ['04','⌕','Laboratoire','Informations sur les analyses et les examens pouvant être proposés sur prescription.'],
 ['05','＋','Soins infirmiers','Soins et accompagnement infirmier dans le respect des protocoles professionnels.'],
 ['06','◷','Prévention et santé',"Sensibilisation, conseils généraux et activités d'éducation à la santé."]
];
?>
<main>
    <section class="page-hero"><div class="container"><span class="eyebrow">NOS PRESTATIONS</span><h1>Des services pour<br><span>vous accompagner.</span></h1><p>Une présentation des principaux domaines d'activité de notre établissement fictif.</p></div></section>
    <section class="section container"><div class="services-grid">
        <?php foreach ($services as $service): ?>
        <article class="service-card"><div class="service-top"><span class="service-icon"><?= htmlspecialchars($service[1], ENT_QUOTES, 'UTF-8'); ?></span><span class="service-index"><?= htmlspecialchars($service[0], ENT_QUOTES, 'UTF-8'); ?></span></div><h2><?= htmlspecialchars($service[2], ENT_QUOTES, 'UTF-8'); ?></h2><p><?= htmlspecialchars($service[3], ENT_QUOTES, 'UTF-8'); ?></p><a href="contact.php">Demander des informations <span>→</span></a></article>
        <?php endforeach; ?>
    </div><p class="disclaimer">Information : Découvrez nos différents services et profitez d'une plateforme conçue pour vous offrir une expérience simple, agréable et accessible. Notre priorité est de vous accompagner en mettant à votre disposition des informations claires sur nos prestations et nos services.</p></section>
</main>
<?php require_once __DIR__ . '/shared/footer.php'; ?>
