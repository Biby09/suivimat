<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/config/init.php';
$page_title = 'À propos | SuiviMat';
$page_description = 'Découvrez SuiviMat : un outil gratuit et open source pour aider les associations à suivre leur matériel, leurs prêts et leurs retours.';

// Même logique que l'accueil : un visiteur crée un compte, un utilisateur connecté va dans son espace
$is_logged_in = isset($_SESSION['user_id']);
$cta_href = $is_logged_in ? '/dashboard' : '/auth/register';
$cta_label = $is_logged_in ? 'Mon espace' : 'Créer un compte';

// Fonctionnalités : affichées en cartes dans la section « Tout ce qu'il faut, rien de plus »
$features = [
    [
        'title' => 'Inventaire clair',
        'text' => 'Chaque objet a sa photo et son statut : disponible, en prêt, perdu ou vendu. Vous savez en un coup d\'œil ce qui est au local.',
    ],
    [
        'title' => 'Catégories sur mesure',
        'text' => 'Rangez votre matériel en catégories et sous-catégories, avec un prix par défaut et des champs personnalisés (taille, couleur, n° de série…).',
    ],
    [
        'title' => 'Codes QR',
        'text' => 'Imprimez un code QR pour chaque objet. Le bouton « Scanner », toujours en bas de l\'écran, ouvre sa fiche en une seconde.',
    ],
    [
        'title' => 'Prêts et retours',
        'text' => 'Enregistrez un prêt, avec ou sans date de retour. Chaque objet garde l\'historique complet de ses emprunts.',
    ],
    [
        'title' => 'Rappels automatiques',
        'text' => 'Un retour en retard ? SuiviMat peut envoyer un e-mail de rappel à l\'emprunteur, sans que vous ayez à y penser.',
    ],
    [
        'title' => 'Dégâts documentés',
        'text' => 'Au retour, notez les éventuels dégâts avec une description et des photos, pour savoir dans quel état est chaque objet.',
    ],
    [
        'title' => 'Contrats de prêt',
        'text' => 'Générez un contrat de prêt en PDF, prêt à être signé, pour formaliser les emprunts importants.',
    ],
    [
        'title' => 'Objets retrouvés',
        'text' => 'Une personne trouve un objet égaré et scanne son code ? Elle arrive sur une page qui l\'aide à vous le rendre.',
    ],
];
?>
<!DOCTYPE html>
<html lang="fr">
<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/head.php'; ?>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

    <main class="home">
        <!-- HERO : texte à gauche, image à droite (même dégradé que l'accueil) -->
        <section class="home-hero text-white">
            <div class="container-fluid home-container">
                <div class="row align-items-center gx-4 gy-5">
                    <div class="col-lg-6 text-center">
                        <h1 class="home-hero-title mb-5">Le matériel de votre association mérite mieux qu'un tableur.</h1>
                        <p class="home-hero-lead mb-5">SuiviMat est né d'un constat simple : dans les associations, le matériel circule beaucoup, et il se perd vite. Nous voulions un outil simple, gratuit et accessible à tous pour savoir à tout moment où il se trouve.</p>
                        <div class="d-flex flex-wrap gap-3 justify-content-center">
                            <a class="btn btn-home" href="<?= $cta_href ?>"><?= $cta_label ?></a>
                            <a class="btn btn-home-outline" href="#fonctionnalites">Voir les fonctionnalités</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <!-- À remplacer par une photo ou un mockup : <img src="/medias/about/hero.jpg" alt="…" class="img-fluid"> -->
                        <div class="home-placeholder home-placeholder-hero" aria-hidden="true"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- POURQUOI : photo à gauche, texte à droite -->
        <section class="home-section">
            <div class="container-fluid home-container">
                <div class="row align-items-center gx-4 gy-5">
                    <div class="col-lg-6">
                        <!-- À remplacer par une photo (local, camp, matériel…) : <img src="/medias/about/pourquoi.jpg" alt="…" class="img-fluid about-photo"> -->
                        <div class="home-placeholder about-placeholder-photo" aria-hidden="true"></div>
                    </div>
                    <div class="col-lg-6 text-center">
                        <h2 class="home-title mb-4">Pourquoi SuiviMat ?</h2>
                        <p class="home-text home-text-narrow mx-auto mb-3">Tentes, outils, sono, matériel de sport… Dans les associations et les clubs, le matériel passe de main en main toute l'année. Le suivi repose souvent sur un tableur, un cahier ou la mémoire d'une seule personne, qui fait ça en plus de tout le reste.</p>
                        <p class="home-text home-text-narrow mx-auto mb-0">Résultat : des objets qui disparaissent, des retours oubliés et beaucoup de temps perdu à chercher. SuiviMat centralise tout au même endroit, partagé avec votre équipe, pour que chacun sache qui a quoi et jusqu'à quand.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FONCTIONNALITÉS : cartes encadrées, 4 par ligne sur ordinateur -->
        <section class="home-section pt-0" id="fonctionnalites">
            <div class="container-fluid home-container">
                <h2 class="home-title text-center mb-2">Tout ce qu'il faut, rien de plus</h2>
                <p class="home-text text-center mb-4">Les outils essentiels pour gérer votre matériel de prêt, sans complexité inutile.</p>
                <div class="row g-4">
                    <?php foreach ($features as $feature): ?>
                        <div class="col-sm-6 col-lg-3">
                            <article class="about-feature">
                                <h3 class="about-feature-title"><?= htmlspecialchars($feature['title']) ?></h3>
                                <p class="home-text mb-0"><?= htmlspecialchars($feature['text']) ?></p>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- SUR LE TERRAIN : texte à gauche, mockup téléphone à droite -->
        <section class="home-section pt-0">
            <div class="container-fluid home-container">
                <div class="row align-items-center gx-4 gy-5">
                    <div class="col-lg-6 text-center order-lg-1 order-2">
                        <h2 class="home-title mb-4">Pensé pour le terrain</h2>
                        <p class="home-text home-text-narrow mx-auto mb-3">SuiviMat fonctionne directement dans le navigateur, sans rien installer. L'interface est d'abord conçue pour le téléphone : vous enregistrez un prêt au local, au dépôt ou pendant un événement, en scannant simplement l'objet.</p>
                        <p class="home-text home-text-narrow mx-auto mb-0">De retour à l'ordinateur, vous retrouvez le même espace pour consulter l'inventaire, préparer vos étiquettes ou exporter la liste de votre matériel au format CSV, lisible par Excel.</p>
                    </div>
                    <div class="col-lg-6 order-lg-2 order-1">
                        <!-- À remplacer par un mockup téléphone : <img src="/medias/mockup/…png" alt="…" class="img-fluid about-phone"> -->
                        <div class="home-placeholder about-placeholder-phone" aria-hidden="true"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ÉQUIPE : photo à gauche, texte à droite -->
        <section class="home-section pt-0">
            <div class="container-fluid home-container">
                <div class="row align-items-center gx-4 gy-5">
                    <div class="col-lg-6">
                        <!-- À remplacer par une photo d'équipe ou de bénévoles : <img src="/medias/about/equipe.jpg" alt="…" class="img-fluid about-photo"> -->
                        <div class="home-placeholder about-placeholder-photo" aria-hidden="true"></div>
                    </div>
                    <div class="col-lg-6 text-center">
                        <h2 class="home-title mb-4">À plusieurs, c'est plus simple</h2>
                        <p class="home-text home-text-narrow mx-auto mb-3">Invitez les autres membres de votre organisation : chacun peut enregistrer des prêts et des retours, et tout le monde voit la même information, à jour.</p>
                        <p class="home-text home-text-narrow mx-auto mb-0">Vous faites partie de plusieurs associations ? Passez de l'une à l'autre avec le même compte. Chaque organisation ne voit que son propre matériel et ses propres emprunteurs.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- VALEURS : les trois cartes de couleur de l'accueil -->
        <section class="home-section pt-0">
            <div class="container-fluid home-container">
                <h2 class="home-title text-center mb-3">Nos engagements</h2>
                <div class="row g-4">
                    <div class="col-lg-4">
                        <article class="home-point home-point-light">
                            <h3 class="home-point-title">Gratuit</h3>
                            <p class="home-text mb-0">SuiviMat est gratuit pour toutes les associations et le restera. Pas d'abonnement, pas de version payante cachée.</p>
                        </article>
                    </div>
                    <div class="col-lg-4">
                        <article class="home-point home-point-primary">
                            <h3 class="home-point-title">Open source</h3>
                            <p class="home-text mb-0">Le code est public sur GitHub : chacun peut voir comment l'outil fonctionne et proposer des améliorations.</p>
                        </article>
                    </div>
                    <div class="col-lg-4">
                        <article class="home-point home-point-secondary">
                            <h3 class="home-point-title">Respect</h3>
                            <p class="home-text mb-0">Vos données sont hébergées en Suisse et ne sont jamais partagées avec des tiers.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- PROJET BÉNÉVOLE : texte seul, resserré -->
        <section class="home-section pt-0 text-center">
            <div class="container-fluid home-container home-container-narrow">
                <h2 class="home-title mb-2">Un projet bénévole</h2>
                <p class="home-text">SuiviMat est développé et maintenu bénévolement, sur du temps libre. Vos retours sont précieux : une idée, un bug, une fonctionnalité qui vous manque ? Écrivez-nous, chaque message est lu.</p>
                <p class="home-text mb-4">Si l'outil vous rend service, vous pouvez aussi soutenir le projet par un don ou simplement en parler à d'autres associations.</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a class="btn btn-home" href="/contact">Nous contacter</a>
                    <a class="btn btn-home-outline" href="https://github.com/Biby09/suivimat" target="_blank" rel="noopener noreferrer">Voir sur GitHub</a>
                </div>
            </div>
        </section>

        <!-- CTA FINAL : même bleu que le footer -->
        <section class="home-cta bg-primary text-white text-center">
            <div class="container-fluid home-container home-container-narrow">
                <h2 class="home-title mb-4">Prêt à simplifier la gestion de votre matériel ?</h2>
                <p class="home-hero-lead mb-4">Créez votre organisation en quelques minutes et enregistrez vos premiers objets.</p>
                <a class="btn btn-home" href="<?= $cta_href ?>"><?= $cta_label ?></a>
            </div>
        </section>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
</body>

</html>
