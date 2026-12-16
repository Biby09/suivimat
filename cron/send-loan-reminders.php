<?php
/*
    Tâche planifiée (cron) à lancer une fois par jour : rappel par e-mail au client 2 jours avant la date de retour prévue.
    Envoyé seulement si l'organisation a activé les rappels (Paramètres › Prêts) et si le client a une adresse e-mail ;
    un seul rappel par prêt (loans.lo_reminder_sent_at), renvoyé si la date de retour change (LoanManager::updateLoan).

    Lancement :
    - chez Infomaniak (planificateur de tâches, qui appelle une URL) : api/cron/loan-reminders.php, protégé par une clé ;
    - en ligne de commande : php cron/send-loan-reminders.php
    Ce fichier n'est jamais accessible directement depuis le navigateur : le dossier cron/ est bloqué par son .htaccess.
    En local, les e-mails sont écrits dans le journal au lieu d'être envoyés (sendMail(), config/init.php) :
        SERVER_NAME=localhost php cron/send-loan-reminders.php
    Exemple de crontab sur un serveur qui le permet (tous les jours à 8 h) :
        0 8 * * * cd /chemin/du/site && php cron/send-loan-reminders.php
    En production, les identifiants de la base doivent être disponibles en variables d'environnement (DB_HOST, DB_NAME, SMTP_HOST…),
    comme pour le site (config/init.php).
*/

// PHP_SAPI vaut « cli » en ligne de commande : sécurité supplémentaire si le .htaccess n'était pas appliqué
// LOAN_REMINDERS_ALLOWED : définie par api/cron/loan-reminders.php après vérification de la clé secrète
if (PHP_SAPI !== 'cli' && !defined('LOAN_REMINDERS_ALLOWED')) {
    http_response_code(403);
    exit('Accès refusé.');
}

// En ligne de commande, il n'y a pas de serveur web : DOCUMENT_ROOT est fixé à la racine du site (dossier parent de cron/)
$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__);
require_once $_SERVER['DOCUMENT_ROOT'] . '/config/init.php';

const REMINDER_DAYS = 2;

// Prêts en cours dont le retour prévu tombe dans les 2 prochains jours, sans rappel envoyé.
// « entre aujourd'hui et dans 2 jours » (et pas « dans exactement 2 jours ») : si la tâche n'a pas tourné un jour,
// le rappel part quand même le lendemain.
$stmt = $mysqlClient->prepare('SELECT loans.id_loan, loans.lo_due_date, clients.cli_firstname, clients.cli_email,
        articles.art_name, articles.art_code, organisations.id_organisation, organisations.org_name
    FROM loans
    JOIN articles ON articles.id_article = loans.idx_article
    JOIN clients ON clients.id_client = loans.idx_client
    JOIN organisations ON organisations.id_organisation = articles.idx_organisation
    WHERE loans.lo_end_date IS NULL
        AND loans.lo_reminder_sent_at IS NULL
        AND loans.lo_due_date BETWEEN CURDATE() AND CURDATE() + INTERVAL ' . REMINDER_DAYS . ' DAY
        AND organisations.org_reminders_enabled = 1
        AND clients.cli_email IS NOT NULL');
$stmt->execute();
$loans = $stmt->fetchAll(PDO::FETCH_ASSOC);

$markSent = $mysqlClient->prepare('UPDATE loans SET lo_reminder_sent_at = NOW() WHERE id_loan = :loan');
$sent = 0;

foreach ($loans as $loan) {
    // « Répondre » écrit aux membres de l'organisation (plusieurs adresses séparées par des virgules)
    $replyTo = implode(', ', $userManager->getEmailsOfOrganisation((int) $loan['id_organisation']));
    $content = [
        'title' => 'Rappel de retour',
        'greeting' => 'Bonjour ' . $loan['cli_firstname'] . ',',
        'intro' => 'Petit rappel : un objet prêté par ' . $loan['org_name'] . ' est bientôt à rendre.',
        'details' => [
            'Objet' => $loan['art_name'],
            'Code' => $loan['art_code'],
            'À rendre le' => formatDate($loan['lo_due_date']),
        ],
        'outro' => 'Si vous avez besoin de le garder plus longtemps, répondez simplement à cet e-mail.',
        'signature' => $loan['org_name'],
    ];

    if (sendMail($loan['cli_email'], 'Rappel : retour de « ' . $loan['art_name'] . ' » le ' . formatDate($loan['lo_due_date']), $content, $replyTo ?: null)) {
        $markSent->execute(['loan' => $loan['id_loan']]);
        $sent++;
    } else {
        error_log('Rappel non envoyé pour le prêt ' . $loan['id_loan']);
    }
}

// Erreur signalée au planificateur de tâches, qui peut alors prévenir par e-mail (sans effet en ligne de commande)
if ($sent < count($loans)) {
    http_response_code(500);
}

echo date('Y-m-d H:i') . ' : ' . $sent . ' rappel(s) envoyé(s) sur ' . count($loans) . " prêt(s) à rappeler\n";
