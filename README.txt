HÔPITAL SANTÉ PLUS — PROJET PHP

1. Pages
- index.php : accueil
- about.php : présentation, historique, mission, vision et objectifs
- services.php : services proposés
- contact.php : coordonnées et formulaire
- traitement.php : réception et validation des données POST

2. Organisation
- shared/header.php : en-tête et menu commun
- shared/footer.php : pied de page commun
- public/css/style.css : feuille de style externe
- public/js/script.js : menu mobile
- public/img/ : dossier des images

3. Points PHP appliqués
- Réutilisation avec require_once.
- Liens actifs calculés en PHP à partir de $page.
- Formulaire envoyé avec POST vers traitement.php.
- Vérification de la soumission avec isset($_POST['envoyer']).
- Vérification des champs obligatoires.
- Affichage sécurisé avec htmlspecialchars().
- Contrôle du format de l'e-mail et de l'âge.


