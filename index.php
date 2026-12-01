<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/config/init.php';
$page_title = 'SuiviMat | Accueil';
$page_description = 'Bienvenue sur SuiviMat, votre application de suivi de matériel de prêt.';

// Lien des boutons d'inscription : un visiteur crée un compte, un utilisateur connecté va dans son espace
$is_logged_in = isset($_SESSION['user_id']);
$cta_href = $is_logged_in ? '/dashboard' : '/auth/register';
$cta_label = $is_logged_in ? 'Mon espace' : 'Créer un compte';

// Questions fréquentes : affichées dans des blocs dépliables (<details>), voir la section FAQ plus bas
$faq = [
    [
        'question' => 'À qui s\'adresse SuiviMat ?',
        'answer' => 'Aux associations, clubs, groupes scouts et petites entreprises qui prêtent du matériel : tentes, outils, matériel sono, équipements sportifs… SuiviMat est pensé pour les responsables du matériel qui font souvent ça en plus de leurs autres tâches. Il n\'y a pas besoin d\'être à l\'aise avec l\'informatique pour l\'utiliser.',
    ],
    [
        'question' => 'Est-ce que je dois installer une application ?',
        'answer' => 'Non. SuiviMat fonctionne directement dans le navigateur de votre téléphone ou de votre ordinateur. L\'interface est d\'abord pensée pour le mobile, pour que vous puissiez enregistrer un prêt sur place, au local ou pendant un événement. Elle reste aussi confortable sur ordinateur.',
    ],
    [
        'question' => 'Comment se passe un prêt, puis un retour ?',
        'answer' => 'Vous choisissez l\'objet et l\'emprunteur, puis vous fixez une date de retour (ou non). Au retour, vous pouvez noter les éventuels dégâts avec une description et une photo. Chaque objet garde ainsi un historique complet de ses prêts et de son état.',
    ],
    [
        'question' => 'Comment savoir où se trouve mon matériel ?',
        'answer' => 'L\'inventaire affiche chaque objet avec sa photo et son statut : disponible, en prêt, perdu ou vendu. Vous pouvez aussi voir, pour chaque emprunteur, la liste des objets qu\'il a en ce moment. C\'est pratique pour vérifier à distance que tout sera rentré avant le prochain camp.',
    ],
    [
        'question' => 'Puis-je organiser mon matériel par catégories ?',
        'answer' => 'Oui. Vous pouvez créer des catégories et des sous-catégories (par exemple « Tentes » puis « Tentes 4 places ») et y ajouter des champs sur mesure, comme une taille, une couleur ou un numéro de série, selon votre type de matériel.',
    ],
    [
        'question' => 'Plusieurs personnes de mon association peuvent-elles l\'utiliser ?',
        'answer' => 'Oui. Vous pouvez inviter d\'autres membres à rejoindre votre organisation pour qu\'ils gèrent les prêts avec vous. Si vous faites partie de plusieurs associations, vous passez de l\'une à l\'autre avec le même compte.',
    ],
    [
        'question' => 'Comment fonctionnent les codes QR ?',
        'answer' => 'Chaque objet reçoit un code unique et un code QR que vous pouvez imprimer et coller dessus. Le bouton « Scanner » est toujours visible en bas de l\'écran. Un scan suffit pour ouvrir la fiche de l\'objet et enregistrer un prêt ou un retour. Si quelqu\'un trouve un objet perdu et scanne le code sans être connecté, il arrive sur une page « Objet perdu ? » qui l\'aide à le rendre.',
    ],
];
?>

<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php'; ?>

<body>
    <?php include 'includes/header.php'; ?>

    <main class="home">
        <!-- HERO : texte à gauche, captures de l'application (téléphone + ordinateur) à droite -->
        <section class="home-hero text-white">
            <div class="container-fluid home-container">
                <div class="row align-items-center gx-4 gy-5">
                    <div class="col-lg-6 text-center">
                        <h1 class="home-hero-title mb-5">Le suivi de votre matériel de prêt, rapidement et facilement.</h1>
                        <p class="home-hero-lead mb-5">Inscrivez votre matériel, enregistrez les prêts et suivez chaque objet dans un espace partagé avec votre organisation.</p>
                        <div class="d-flex flex-wrap gap-3 justify-content-center">
                            <a class="btn btn-home" href="<?= $cta_href ?>"><?= $cta_label ?></a>
                            <a class="btn btn-home-outline" href="/about.php">En savoir plus</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                             <img src="/medias/mockup/mockup-pc-mobile.png" alt="SuiviMat sur téléphone et ordinateur" class="img-fluid">
                    </div>
                </div>
            </div>
        </section>

        <!-- PROBLÈME : capture de l'inventaire à gauche, texte à droite -->
        <section class="home-section">
            <div class="container-fluid home-container">
                <div class="row align-items-center gx-4 gy-5">
                    <div class="col-lg-6">
                             <img src="/medias/mockup/mockup-pc.png" alt="Inventaire de SuiviMat sur un ordinateur" class="img-fluid">
                    </div>
                    <div class="col-lg-6 text-center">
                        <h2 class="home-title mb-4">Fini les tableurs interminables et les objets disparus</h2>
                        <p class="home-text home-text-narrow mx-auto mb-4">Avec SuiviMat, tous vos objets enregistrés sont suivis. Vous pouvez à tout moment savoir quel objet est emprunté par qui, fixer une date de retour et paramétrer l'envoi automatique d'un e-mail de rappel en cas de retard.</p>
                        <a class="btn btn-home" href="<?= $cta_href ?>">Commencer maintenant</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- SUIVIMAT EN 3 POINTS : trois cartes de couleur, du plus clair au plus foncé -->
        <section class="home-section pt-0">
            <div class="container-fluid home-container">
                <h2 class="home-title text-center mb-3">SuiviMat en 3 points</h2>
                <div class="row g-4">
                    <div class="col-lg-4">
                        <article class="home-point home-point-light">
                            <h3 class="home-point-title">Vitesse</h3>
                            <p class="home-text mb-0">Scannez le code QR d'un objet pour l'identifier et enregistrer un prêt en quelques secondes.</p>
                        </article>
                    </div>
                    <div class="col-lg-4">
                        <article class="home-point home-point-primary">
                            <h3 class="home-point-title">Simplicité</h3>
                            <p class="home-text mb-0">SuiviMat est construit avec une interface simple, qui vise avant tout la praticité.</p>
                        </article>
                    </div>
                    <div class="col-lg-4">
                        <article class="home-point home-point-secondary">
                            <h3 class="home-point-title">Accessibilité</h3>
                            <p class="home-text mb-0">SuiviMat est accessible depuis n'importe quel appareil, aussi bien votre ordinateur que votre smartphone.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- OPEN SOURCE : texte à gauche, logo GitHub à droite -->
        <section class="home-section">
            <div class="container-fluid home-container">
                <div class="row align-items-center gx-4 gy-5">
                    <div class="col-lg-8 text-center">
                        <h2 class="home-title mb-5">Une plateforme open source</h2>
                        <p class="home-text mb-5">Le code source de SuiviMat est entièrement open source et disponible sur GitHub. SuiviMat ne partage pas vos données personnelles avec des tiers et les enregistre uniquement sur des serveurs en Suisse.</p>
                        <a class="btn btn-home-outline" href="https://github.com/Biby09/suivimat" target="_blank" rel="noopener noreferrer">Voir sur GitHub</a>
                    </div>
                    <div class="col-lg-4 text-center">
                        <img src="/medias/github.svg" alt="" class="home-github-logo" aria-hidden="true">
                    </div>
                </div>
            </div>
        </section>

        <!-- GRATUIT -->
        <section class="home-section pt-0 text-center">
            <div class="container-fluid home-container home-container-narrow">
                <h2 class="home-title mb-2">Gratuit. Vraiment.</h2>
                <p class="home-text">SuiviMat est entièrement gratuit pour toute personne ou association qui souhaite mieux suivre son matériel de prêt, et il le restera.</p>
                <p class="home-text mb-3">Derrière l'outil, il y a des frais d'hébergement et surtout de nombreuses heures de travail bénévole pour le maintenir, le corriger et le faire évoluer. Si SuiviMat vous rend service, vous pouvez soutenir le projet par un don, ou simplement en le faisant connaître autour de vous.</p>
                <a class="btn btn-home" href="/contact">Soutenir SuiviMat</a>
            </div>
        </section>

        <!-- COMMENT ÇA MARCHE : 4 étapes, chacune avec une image -->
        <section class="home-section pt-0">
            <div class="container-fluid home-container">
                <h2 class="home-title text-center mb-3">Comment ça marche ?</h2>
                <ol class="row g-4 list-unstyled mb-0">
                    <li class="col-sm-6 col-lg-3 text-center">
                        <!-- À remplacer par l'image de l'étape 1 : <img src="/medias/accueil/etape-1.jpg" alt="…" class="home-step-img"> -->
                        <div class="home-placeholder home-step-img mb-2" aria-hidden="true"></div>
                        <p class="home-text mb-0">Créez votre compte et enregistrez votre association.</p>
                    </li>
                    <li class="col-sm-6 col-lg-3 text-center">
                        <!-- À remplacer par l'image de l'étape 2 : <img src="/medias/accueil/etape-2.jpg" alt="…" class="home-step-img"> -->
                        <div class="home-placeholder home-step-img mb-2" aria-hidden="true"></div>
                        <p class="home-text mb-0">Téléchargez, imprimez et collez les codes QR sur vos articles de prêt. Impossible d'y apposer les codes QR ? Vous pouvez également y inscrire uniquement le code à 4 caractères afin de les identifier.</p>
                    </li>
                    <li class="col-sm-6 col-lg-3 text-center">
                        <!-- À remplacer par l'image de l'étape 3 : <img src="/medias/accueil/etape-3.jpg" alt="…" class="home-step-img"> -->
                        <div class="home-placeholder home-step-img mb-2" aria-hidden="true"></div>
                        <p class="home-text mb-0">Enregistrez vos objets dans SuiviMat à l'aide de leur code QR ou de leur code.</p>
                    </li>
                    <li class="col-sm-6 col-lg-3 text-center">
                        <!-- À remplacer par l'image de l'étape 4 : <img src="/medias/accueil/etape-4.jpg" alt="…" class="home-step-img"> -->
                        <div class="home-placeholder home-step-img mb-2" aria-hidden="true"></div>
                        <p class="home-text mb-0">Saisissez vos premiers emprunts et gérez vos prêts avec SuiviMat.</p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- FAQ : <details> est un bloc dépliable natif du navigateur (pas de JavaScript),
             <summary> est la ligne cliquable qui reste visible -->
        <section class="home-section pt-0">
            <div class="container-fluid home-container">
                <h2 class="home-title text-center mb-3">Foire aux questions</h2>
                <div class="home-faq">
                    <?php foreach ($faq as $item): ?>
                        <details class="home-faq-item">
                            <summary><?= htmlspecialchars($item['question']) ?></summary>
                            <p class="home-text mb-0"><?= htmlspecialchars($item['answer']) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- CTA FINAL : même bleu que le footer, les deux se suivent sans séparation -->
        <section class="home-cta bg-primary text-white text-center">
            <div class="container-fluid home-container home-container-narrow">
                <h2 class="home-title mb-4">Commencez dès aujourd'hui</h2>
                <p class="home-hero-lead mb-4">Simplifiez la gestion du matériel de votre association en quelques clics.</p>
                <a class="btn btn-home" href="<?= $cta_href ?>"><?= $cta_label ?></a>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>

</html>
