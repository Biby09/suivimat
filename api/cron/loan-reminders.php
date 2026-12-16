<?php
/*
    Lance les rappels de prêt (cron/send-loan-reminders.php) depuis une adresse web, pour le planificateur de tâches
    d'Infomaniak : sur un hébergement mutualisé, il appelle une URL et ne peut pas lancer un script en ligne de commande.
        https://suivimat.florianlovis.ch/api/cron/loan-reminders.php?token=…   (une fois par jour)
    PUBLIC, mais protégé par une clé secrète : variable d'environnement CRON_TOKEN (au moins 32 caractères).
    Réponses : 200 = terminé, 403 = clé absente ou fausse, 500 = au moins un rappel n'a pas pu être envoyé.
*/

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store'); // jamais de réponse gardée en cache : chaque appel doit vraiment lancer la tâche

$expectedToken = (string) getenv('CRON_TOKEN');
$token = $_GET['token'] ?? '';

// Clé non configurée ou trop courte : accès toujours refusé (une clé vide ne doit jamais être acceptée).
// hash_equals : comparaison à durée constante, le temps de réponse ne permet pas de deviner la clé
if (strlen($expectedToken) < 32 || !is_string($token) || !hash_equals($expectedToken, $token)) {
    http_response_code(403);
    exit("Accès refusé.\n");
}

const LOAN_REMINDERS_ALLOWED = true; // vérifiée par le script, qui refuse sinon d'être lancé depuis le web
require dirname(__DIR__, 2) . '/cron/send-loan-reminders.php';
