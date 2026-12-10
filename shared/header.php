<?php
if (!isset($page)) { $page = ''; }
if (!isset($titre)) { $titre = 'Hôpital Santé Plus'; }
$navigation = [
    'accueil' => ['label' => 'Accueil', 'url' => 'index.php'],
    'about' => ['label' => 'À propos', 'url' => 'about.php'],
    'services' => ['label' => 'Services', 'url' => 'services.php'],
    'contact' => ['label' => 'Contact', 'url' => 'contact.php'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hôpital Santé Plus : information, prévention et orientation des patients.">
    <title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8'); ?> | Hôpital Santé Plus</title>
    <link rel="stylesheet" href="public/css/style.css">
    <script src="public/js/script.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php" aria-label="Hôpital Santé Plus - Accueil">
            <span class="brand-symbol">✚</span>
            <span class="brand-name">Hôpital <strong>Santé Plus</strong><small>PRENDRE SOIN, ENSEMBLE</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false">☰</button>
       <nav class="main-nav" aria-label="Navigation principale">

    <a href="index.php"
       class="<?php echo (isset($page) && $page == 'accueil') ? 'active' : ''; ?>">
        Accueil
    </a>

    <a href="about.php"
       class="<?php echo (isset($page) && $page == 'about') ? 'active' : ''; ?>">
        À propos
    </a>

    <a href="services.php"
       class="<?php echo (isset($page) && $page == 'services') ? 'active' : ''; ?>">
        Services
    </a>

    <a href="contact.php"
       class="<?php echo (isset($page) && $page == 'contact') ? 'active' : ''; ?>">
        Contact
    </a>

    <a class="nav-cta" href="contact.php">
        Rendez-vous <span>↗</span>
    </a>

</nav>
    </div>
</header>
