<?php
$page = 'contact';
$titre = 'Contact';
require_once __DIR__ . '/shared/header.php';
?>
<main>
    <section class="page-hero"><div class="container"><span class="eyebrow">RESTONS EN CONTACT</span><h1>Parlons de <span>vos besoins.</span></h1><p>Remplissez le formulaire pour transmettre une demande d'information ou de rendez-vous.</p></div></section>
    <section class="section container contact-layout">
        <aside class="contact-info"><span class="eyebrow">COORDONNÉES</span><h2>Comment nous joindre ?</h2><p>Retrouvez ici les coordonnées de démonstration de Hôpital Santé Plus.</p>
            <div class="contact-detail"><span>⌖</span><div><strong>Adresse</strong><p>Port-au-Prince, Haïti</p></div></div>
            <div class="contact-detail"><span>☎</span><div><strong>Téléphone</strong><a href="tel:+50942275268"><p>(+509) 42275268</p></a></div></div>
            <div class="contact-detail"><span>✉</span><div><strong>Courriel</strong><a href="index.php"><p>contact@santeplus.com</p></a></div></div>
            <div class="notice-box"><strong>Important</strong><p>Bienvenue à Hôpital Santé Plus !

Nous sommes heureux de vous accueillir sur notre plateforme. Ce formulaire vous permet de nous contacter, de demander des informations sur nos services et de prendre un rendez-vous. Notre équipe est à votre écoute pour vous accompagner et répondre à vos besoins avec attention et professionnalisme.</p></div>
        </aside>
        <form class="contact-form" action="traitement.php" method="POST">
            <h2>Formulaire de contact</h2><p class="form-intro">Les champs marqués d'un astérisque (*) sont obligatoires.</p>
            <div class="form-row">
                <label>Nom et prénom *<input type="text" name="nom" placeholder="Votre nom complet" required maxlength="100"></label>
                <label>Adresse e-mail *<input type="email" name="email" placeholder="exemple@email.com" required maxlength="150"></label>
            </div>
            <div class="form-row">
                <label>Âge *<input type="number" name="age" min="1" max="120" placeholder="Votre âge" required></label>
                <label>Téléphone *<input type="tel" name="telephone" placeholder="+509 ..." required maxlength="25"></label>
            </div>
            <div class="form-row">
                <label>Date de naissance<input type="date" name="date_naissance"></label>
                <label>Département *
                    <select name="departement" required>
                        <option value="">Choisir un département</option><option>Ouest</option><option>Sud</option><option>Nord</option><option>Artibonite</option><option>Centre</option><option>Nord-Est</option><option>Nord-Ouest</option><option>Sud-Est</option><option>Grand'Anse</option><option>Nippes</option>
                    </select>
                </label>
            </div>
            <fieldset><legend>Vous êtes *</legend><div class="choice-line"><label><input type="radio" name="profil" value="Patient" required> Patient</label><label><input type="radio" name="profil" value="Parent ou accompagnateur"> Parent ou accompagnateur</label><label><input type="radio" name="profil" value="Autre"> Autre</label></div></fieldset>
            <fieldset><legend>Objet de votre demande *</legend><div class="choice-line"><label><input type="checkbox" name="interets[]" value="Demande de rendez-vous"> Rendez-vous</label><label><input type="checkbox" name="interets[]" value="Informations sur les services"> Informations sur les services</label><label><input type="checkbox" name="interets[]" value="Prévention"> Prévention</label></div></fieldset>
            <label>Votre message *<textarea name="message" rows="5" placeholder="Écrivez votre demande générale ici..." required maxlength="1500"></textarea></label>
            <button class="btn btn-primary submit-btn" type="submit" name="envoyer" value="1">Envoyer ma demande <span>→</span></button>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/shared/footer.php'; ?>
