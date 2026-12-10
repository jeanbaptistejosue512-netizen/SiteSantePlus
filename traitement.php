<?php
declare(strict_types=1);
$page = '';
$titre = 'Confirmation de la demande';
require_once __DIR__ . '/shared/header.php';

function nettoyer(string $valeur): string {
    return htmlspecialchars(trim($valeur), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$erreurs = [];
$donnees = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['envoyer'])) {
    $erreurs[] = "Aucune demande n'a été soumise depuis le formulaire.";
} else {
    $champs = ['nom', 'email', 'age', 'telephone', 'departement', 'profil', 'message'];
    foreach ($champs as $champ) {
        if (!isset($_POST[$champ]) || trim((string)$_POST[$champ]) === '') {
            $erreurs[] = "Le champ « " . $champ . " » est obligatoire.";
        }
    }

    $donnees['nom'] = nettoyer((string)($_POST['nom'] ?? ''));
    $donnees['email'] = nettoyer((string)($_POST['email'] ?? ''));
    $donnees['age'] = nettoyer((string)($_POST['age'] ?? ''));
    $donnees['telephone'] = nettoyer((string)($_POST['telephone'] ?? ''));
    $donnees['date_naissance'] = nettoyer((string)($_POST['date_naissance'] ?? 'Non renseignée'));
    $donnees['departement'] = nettoyer((string)($_POST['departement'] ?? ''));
    $donnees['profil'] = nettoyer((string)($_POST['profil'] ?? ''));
    $donnees['message'] = nettoyer((string)($_POST['message'] ?? ''));
    $choix = $_POST['interets'] ?? [];
    if (!is_array($choix)) { $choix = []; }
    $donnees['interets'] = array_map(static fn($v) => nettoyer((string)$v), $choix);

    if ($donnees['email'] !== '' && !filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($donnees['age'] !== '' && (!ctype_digit((string)$_POST['age']) || (int)$_POST['age'] < 1 || (int)$_POST['age'] > 120)) {
        $erreurs[] = "Veuillez saisir un âge valide.";
    }
}
?>
<main class="section container result-page">
    <?php if ($erreurs): ?>
        <div class="result-card error-card"><span class="result-icon">!</span><span class="eyebrow">VÉRIFICATION DU FORMULAIRE</span><h1>Demande non validée</h1><p>Veuillez corriger les éléments suivants :</p><ul><?php foreach ($erreurs as $erreur): ?><li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></li><?php endforeach; ?></ul><a class="btn btn-primary" href="contact.php">Retour au formulaire</a></div>
    <?php else: ?>
        <div class="result-card"><span class="result-icon">✓</span><span class="eyebrow">FORMULAIRE TRAITÉ</span><h1>Merci, <?= $donnees['nom']; ?> !</h1><p>Votre demande a été reçue et les informations saisies sont affichées ci-dessous à titre de démonstration.</p>
            <div class="submitted-data">
                <div><strong>Nom</strong><span><?= $donnees['nom']; ?></span></div>
                <div><strong>E-mail</strong><span><?= $donnees['email']; ?></span></div>
                <div><strong>Âge</strong><span><?= $donnees['age']; ?></span></div>
                <div><strong>Téléphone</strong><span><?= $donnees['telephone']; ?></span></div>
                <div><strong>Date de naissance</strong><span><?= $donnees['date_naissance']; ?></span></div>
                <div><strong>Département</strong><span><?= $donnees['departement']; ?></span></div>
                <div><strong>Profil</strong><span><?= $donnees['profil']; ?></span></div>
                <div><strong>Objet(s)</strong><span><?= $donnees['interets'] ? implode(', ', $donnees['interets']) : 'Aucun choix'; ?></span></div>
                <div class="message-data"><strong>Message</strong><span><?= nl2br($donnees['message']); ?></span></div>
            </div>
            <a class="btn btn-primary" href="index.php">Retour à l'accueil</a>
        </div>
    <?php endif; ?>
</main>
<?php require_once __DIR__ . '/shared/footer.php'; ?>
