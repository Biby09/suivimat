<?php
/*
    Modèle des e-mails envoyés par sendMail() (config/init.php) : même contenu en HTML et en texte brut.
    Contraintes des messageries, différentes d'un site : mise en page en <table>, styles directement sur les balises
    (pas de feuille CSS ni de Bootstrap), pas de SVG (le logo est donc écrit en texte).

    $content, clés toutes facultatives sauf title :
        title     titre affiché en haut de l'e-mail
        greeting  « Bonjour Marie, »
        intro     premier paragraphe
        message   texte écrit par une personne, affiché dans un encadré (retours à la ligne conservés)
        details   tableau libellé => valeur
        button    ['label' => …, 'url' => …]
        outro     dernier paragraphe
        signature « L'équipe SuiviMat », nom de l'organisation…
    Les valeurs sont du texte simple : elles sont échappées ici, ne pas y mettre de HTML.
*/

const MAIL_SITE_URL = 'https://suivimat.florianlovis.ch';

function renderMailHtml(array $content): string
{
    // Échappe le texte (aucun HTML reçu d'un formulaire n'est interprété) et garde les retours à la ligne
    $text = fn(string $value): string => nl2br(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));

    // Couleurs du site (style/scss/style.scss), à recopier ici si elles changent
    $primary = '#2036a5';
    $muted = '#6b7280';
    $border = '#e5e7eb';
    $paragraph = 'margin:0 0 20px;font-size:16px;line-height:1.5;';
    $details = $content['details'] ?? [];

    ob_start(); // le HTML qui suit est gardé en mémoire au lieu d'être affiché ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title><?= $text($content['title']) ?></title>
</head>
<body style="margin:0;padding:0;background-color:#f3f4f6;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f3f4f6;font-family:Inter,Arial,Helvetica,sans-serif;color:#1f2937;">
<tr><td align="center" style="padding:16px 12px 32px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;background-color:#ffffff;border-radius:16px;overflow:hidden;">
        <!-- Dégradé de l'accueil ; background-color pour les messageries qui n'affichent pas les dégradés -->
        <tr><td bgcolor="#1a11a6" style="padding:22px 32px;background-color:#1a11a6;background-image:linear-gradient(120deg,#000000 15%,#1a11a6 80%);">
            <a href="<?= MAIL_SITE_URL ?>" style="color:#ffffff;font-size:24px;font-weight:700;text-decoration:none;">SuiviMat</a>
        </td></tr>
        <tr><td style="padding:32px;word-break:break-word;">
            <h1 style="margin:0 0 24px;font-size:21px;line-height:1.3;font-weight:700;"><?= $text($content['title']) ?></h1>
            <?php if (!empty($content['greeting'])): ?>
                <p style="<?= $paragraph ?>"><?= $text($content['greeting']) ?></p>
            <?php endif; ?>
            <?php if (!empty($content['intro'])): ?>
                <p style="<?= $paragraph ?>"><?= $text($content['intro']) ?></p>
            <?php endif; ?>
            <?php if (!empty($content['message'])): ?>
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 24px;">
                    <tr><td style="padding:14px 16px;background-color:#f3f5fc;border-left:4px solid <?= $primary ?>;font-size:16px;line-height:1.5;"><?= $text($content['message']) ?></td></tr>
                </table>
            <?php endif; ?>
            <?php if ($details): ?>
                <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 24px;border:1px solid <?= $border ?>;border-radius:8px;border-collapse:separate;">
                    <?php foreach ($details as $label => $value):
                        $line = $label === array_key_first($details) ? '' : "border-top:1px solid $border;"; ?>
                        <tr>
                            <td width="35%" valign="top" style="padding:12px 14px;font-size:14px;color:<?= $muted ?>;<?= $line ?>"><?= $text($label) ?></td>
                            <td valign="top" style="padding:12px 14px;font-size:14px;font-weight:700;<?= $line ?>"><?= $text($value) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
            <?php if (!empty($content['button'])): ?>
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 24px;">
                    <tr><td bgcolor="<?= $primary ?>" style="border-radius:8px;background-color:<?= $primary ?>;">
                        <a href="<?= $text($content['button']['url']) ?>" style="display:inline-block;padding:14px 26px;color:#ffffff;font-size:16px;font-weight:700;text-decoration:none;"><?= $text($content['button']['label']) ?></a>
                    </td></tr>
                </table>
                <p style="margin:0 0 24px;font-size:13px;line-height:1.6;color:<?= $muted ?>;">Le bouton ne fonctionne pas ? Copiez ce lien dans votre navigateur :<br>
                    <a href="<?= $text($content['button']['url']) ?>" style="color:<?= $primary ?>;text-decoration:underline;word-break:break-all;"><?= $text($content['button']['url']) ?></a></p>
            <?php endif; ?>
            <?php if (!empty($content['outro'])): ?>
                <p style="<?= $paragraph ?>"><?= $text($content['outro']) ?></p>
            <?php endif; ?>
            <?php if (!empty($content['signature'])): ?>
                <p style="margin:0;font-size:16px;line-height:1.5;">Cordialement,<br><?= $text($content['signature']) ?></p>
            <?php endif; ?>
        </td></tr>
    </table>
    <p style="max-width:520px;margin:20px auto 0;font-size:12px;line-height:1.5;color:<?= $muted ?>;text-align:center;">Cet e-mail a été envoyé automatiquement par <a href="<?= MAIL_SITE_URL ?>" style="color:<?= $muted ?>;text-decoration:underline;">SuiviMat</a>, la gestion du matériel de prêt.</p>
</td></tr>
</table>
</body>
</html>
<?php
    return ob_get_clean();
}

/** Version texte brut du même contenu, pour les messageries qui n'affichent pas le HTML. */
function renderMailText(array $content): string
{
    $details = [];
    foreach ($content['details'] ?? [] as $label => $value) {
        $details[] = "$label : $value";
    }

    $blocks = [
        $content['greeting'] ?? '',
        $content['intro'] ?? '',
        $content['message'] ?? '',
        implode("\n", $details),
        !empty($content['button']) ? $content['button']['label'] . ' : ' . $content['button']['url'] : '',
        $content['outro'] ?? '',
        !empty($content['signature']) ? "Cordialement,\n" . $content['signature'] : '',
    ];

    // Blocs vides retirés, les autres séparés par une ligne vide
    return implode("\n\n", array_filter($blocks, fn(string $block): bool => $block !== '')) . "\n";
}
