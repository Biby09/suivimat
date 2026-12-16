<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/config/session.php';

// Initialisation du PDO;

if (($_SERVER['SERVER_NAME'] === 'localhost') || ($_SERVER['SERVER_NAME'] === '192.168.1.127' || $_SERVER['SERVER_NAME'] === '10.229.56.99')) {
    $MYSQL_HOST = 'localhost';
    $MYSQL_PORT = 3306;
    $MYSQL_NAME = 'suivimat';
    $MYSQL_USER = 'root';
    $MYSQL_PASSWORD = 'root';

} else {
    $MYSQL_HOST = getenv('DB_HOST');
    $MYSQL_PORT = getenv('DB_PORT');
    $MYSQL_NAME = getenv('DB_NAME');
    $MYSQL_USER = getenv('DB_USER');
    $MYSQL_PASSWORD = getenv('DB_PASSWORD');

    if (!$MYSQL_HOST || !$MYSQL_PORT || !$MYSQL_NAME || !$MYSQL_USER || $MYSQL_PASSWORD === false) {
        error_log('Configuration de base de données manquante');
        die('Erreur de configuration de la base de données.');
    }
}


try {
    $mysqlClient = new PDO(
        sprintf('mysql:host=%s;dbname=%s;port=%s;charset=utf8', $MYSQL_HOST, $MYSQL_NAME, $MYSQL_PORT),
        $MYSQL_USER,
        $MYSQL_PASSWORD
    );

    $mysqlClient->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $exception) {
    error_log('Connexion à la base de données impossible : ' . $exception->getMessage());
    die('Erreur de connexion à la base de données.');
}

date_default_timezone_set('UTC');
$mysqlClient->exec("SET time_zone = '+00:00'");

// Version de l'application, affichée dans les footers (includes/footer.php et includes/app-footer.php)
const APP_VERSION = '0.0.0';

// Dossier des PDF de codes QR générés (api/organisation/generate-qr-codes.php les écrit, qr-pdf.php les sert).
// Dans le dossier temporaire du système, hors du site : aucun fichier n'est accessible directement par une adresse.
// define() et non const : la valeur est calculée par une fonction
define('QR_PDF_DIRECTORY', sys_get_temp_dir() . '/suivimat-qr-pdf');

/**
 * URL d'un fichier statique (JS, CSS) suivie de sa date de modification : « /scripts/x.js?v=1793800000 ».
 * Le numéro change à chaque modification du fichier, le navigateur ne peut donc pas garder une ancienne version en cache.
 * Utilisation : <script src="<?= asset('/scripts/x.js') ?>" defer></script>
 */
function asset(string $path): string
{
    return $path . '?v=' . filemtime($_SERVER['DOCUMENT_ROOT'] . $path);
}

/**
 * Adresse où renvoyer après la connexion (?redirect=…), seulement si elle est interne au site :
 * « /dashboard/account/ » est acceptée ; « https://autre-site.com », « //autre-site.com » ou « /\autre-site.com »
 * sont refusées (sinon un lien piégé pourrait renvoyer vers un faux site juste après la connexion).
 */
function safeRedirect(?string $path, string $default = '/dashboard'): string
{
    $path = (string) $path;
    // Doit commencer par un seul « / » (chemin du site) : « // » et « /\ » mènent vers un autre domaine
    $isInternal = str_starts_with($path, '/') && !str_starts_with($path, '//') && !str_starts_with($path, '/\\');
    return $isInternal ? $path : $default;
}

/**
 * Date de la base (« 2026-11-04 » ou « 2026-11-04 15:30:00 ») au format suisse : « 04.11.2026 »
 */
function formatDate(string $date): string
{
    return date('d.m.Y', strtotime($date));
}

/**
 * Date reçue d'un formulaire (<input type="date"> : AAAA-MM-JJ) : renvoyée telle quelle si elle existe,
 * null sinon (« 2026-02-30 », « demain », texte vide…).
 */
function parseDate(string $text): ?string
{
    // « ! » : les parties absentes (heure) valent 0 ; la date relue doit être identique (PHP changerait le 30 février en 2 mars)
    $date = DateTime::createFromFormat('!Y-m-d', $text);
    return $date && $date->format('Y-m-d') === $text ? $text : null;
}

/**
 * Adresse e-mail facultative reçue d'un formulaire (ex. e-mail d'un client) :
 * null si le champ est vide, l'adresse si elle est valide (100 caractères au plus), false si elle est invalide.
 * string|false|null : type « union », la fonction peut renvoyer l'un de ces trois types.
 */
function parseOptionalEmail(string $text): string|false|null
{
    $text = trim($text);
    if ($text === '') {
        return null;
    }
    return mb_strlen($text) <= 100 ? filter_var($text, FILTER_VALIDATE_EMAIL) : false;
}

/**
 * Envoie un e-mail en HTML, avec une version texte brut de secours, par SMTP avec PHPMailer (Composer, dossier vendor/).
 * Variables d'environnement : SMTP_HOST, SMTP_PORT (465 par défaut, ou 587), SMTP_USER, SMTP_PASSWORD et, facultatif,
 * MAIL_FROM (adresse d'expéditeur, SMTP_USER par défaut). $content : titre, paragraphes, bouton…
 * (clés décrites dans includes/mail-template.php). $replyTo : adresse à laquelle « Répondre » écrira (plusieurs possibles, séparées par des virgules).
 * En local (localhost), l'e-mail n'est PAS envoyé : sa version texte est écrite dans le journal d'erreurs de PHP
 * (error_log), pour tester sans écrire à de vraies personnes. Renvoie true si l'envoi (ou l'écriture locale) a réussi.
 */
function sendMail(string $to, string $subject, array $content, ?string $replyTo = null): bool
{
    require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/mail-template.php';
    $text = renderMailText($content);

    if (in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true)) {
        error_log("[sendMail local, non envoyé] À : $to | Sujet : $subject | Répondre à : $replyTo\n$text");
        return true;
    }

    $host = getenv('SMTP_HOST');
    $user = getenv('SMTP_USER');
    $password = getenv('SMTP_PASSWORD');
    if (!$host || !$user || !$password) {
        error_log('Configuration SMTP manquante : e-mail non envoyé');
        return false;
    }

    // Chargé ici et non en haut du fichier : seules les pages qui envoient un e-mail en ont besoin
    require_once $_SERVER['DOCUMENT_ROOT'] . '/vendor/autoload.php';

    // true : PHPMailer lance une exception en cas d'erreur (au lieu de renvoyer false)
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->Port = (int) (getenv('SMTP_PORT') ?: 465);
        $mail->SMTPAuth = true;
        $mail->Username = $user;
        $mail->Password = $password;
        // Connexion toujours chiffrée : dès le début sur le port 465 (SMTPS), juste après la connexion sinon (STARTTLS)
        $mail->SMTPSecure = $mail->Port === 465 ? $mail::ENCRYPTION_SMTPS : $mail::ENCRYPTION_STARTTLS;
        $mail->Timeout = 10; // secondes : la page ne reste pas bloquée si le serveur d'e-mails ne répond pas
        $mail->CharSet = $mail::CHARSET_UTF8;
        $mail->Encoding = $mail::ENCODING_BASE64; // accents et longues lignes passent sans être abîmés

        $mail->setFrom(getenv('MAIL_FROM') ?: $user, 'SuiviMat');
        $mail->addAddress($to);
        foreach (array_filter(array_map('trim', explode(',', $replyTo ?? ''))) as $address) {
            $mail->addReplyTo($address);
        }

        $mail->isHTML();
        $mail->Subject = $subject;
        $mail->Body = renderMailHtml($content);
        $mail->AltBody = $text; // affiché par les messageries qui ne lisent pas le HTML

        return $mail->send();
    } catch (PHPMailer\PHPMailer\Exception $exception) {
        error_log('E-mail non envoyé : ' . $exception->getMessage());
        return false;
    }
}

// Initialisation des managers principaux
require_once $_SERVER['DOCUMENT_ROOT'] . '/class/user/userManager.php';
$userManager = new UserManager($mysqlClient);