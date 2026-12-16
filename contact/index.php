<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/config/init.php';?>
<!DOCTYPE html>
<html lang="fr">

<?php
$page_title = 'Contacter SuiviMat';
$page_description = 'Une question sur SuiviMat ? Contactez notre équipe au sujet de la gestion du matériel associatif.';
include $_SERVER['DOCUMENT_ROOT'] . '/includes/head.php'; ?>

<body>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

    <main class="home">
        <!-- HERO : même dégradé que l'accueil, texte seul -->
        <section class="home-hero text-white text-center">
            <div class="container-fluid home-container home-container-narrow">
                <h1 class="home-hero-title mb-4">Contactez-nous</h1>
                <p class="home-hero-lead mb-0">Une question, une suggestion ou besoin d'aide ? Écrivez-nous, chaque message est lu et nous vous répondons dès que possible.</p>
            </div>
        </section>

        <!-- AIDE + FORMULAIRE : explications à gauche, formulaire encadré à droite (dessous sur mobile) -->
        <section class="home-section">
            <div class="container-fluid home-container">
                <div class="row gx-5 gy-5 align-items-center">
                    <div class="col-lg-5 text-center text-lg-start">
                        <h2 class="home-title mb-4">Comment pouvons-nous vous aider ?</h2>
                        <ul class="contact-reasons list-unstyled mb-4">
                            <li>
                                <h3 class="about-feature-title">Une question</h3>
                                <p class="home-text mb-0">Sur le fonctionnement de SuiviMat ou la mise en place pour votre association. Vous trouverez peut-être déjà la réponse dans la <a href="/#faq">foire aux questions</a>.</p>
                            </li>
                            <li>
                                <h3 class="about-feature-title">Un problème</h3>
                                <p class="home-text mb-0">Quelque chose ne fonctionne pas comme prévu ? Décrivez ce que vous faisiez, sur quel appareil, et ce qui s'est passé.</p>
                            </li>
                            <li>
                                <h3 class="about-feature-title">Une idée</h3>
                                <p class="home-text mb-0">Une fonctionnalité vous manque ? SuiviMat évolue grâce aux retours des associations qui l'utilisent.</p>
                            </li>
                        </ul>
                        <p class="home-text mb-0">Vous êtes développeur ? Le projet est aussi <a href="https://github.com/Biby09/suivimat" target="_blank" rel="noopener noreferrer">sur GitHub</a>.</p>
                    </div>
                    <div class="col-lg-7">
                        <div class="contact-form-card">
                            <div id="formMessage"></div>
                            <form id="contactForm">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Nom</label>
                                        <input type="text" class="form-control" name="name" id="name" placeholder="Votre nom" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">E-mail</label>
                                        <input type="email" class="form-control" name="email" id="email" placeholder="Votre adresse e-mail" maxlength="50" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="subject" class="form-label">Sujet</label>
                                        <input type="text" class="form-control" name="subject" id="subject" maxlength="100" placeholder="Sujet de votre message" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="message" class="form-label">Message</label>
                                        <textarea class="form-control" name="message" id="message" rows="6" placeholder="Votre message" required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-home w-100">Envoyer</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    <script src="/scripts/sendForm.js"></script>
    <script>
        document.getElementById("contactForm").addEventListener("submit", async (e) => {
            e.preventDefault();

            await sendForm(e.target, "submit-contact.php", {
                messageContainer: "#formMessage",
                successMessage: "Votre message a été envoyé avec succès !",
                errorMessage: "Une erreur est survenue. Veuillez réessayer plus tard.",
                loadingMessage: "Envoi en cours..."
            });

        });
    </script>
</body>

</html>