<?php
require_once 'send.php';
// $config = require 'config.php';

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? false);

// تنظيف البيانات
function clean($s) {
    return trim(strip_tags(str_replace(["\r","\n","%0a","%0d"], ' ', $s)));
}

$name  = clean($name);
$email = clean($email);
$message ? 'from :'.$email . $message : '' ;
SendToEmail('khouilidayoub4@gmail.com', "Nouveau message de $name", $message) ? header('Location: index.php?send=1') : header('Location: index.php?error=1');
// SendToEmail('khouilidayoub4@gmail.com', "Nouveau message de $name", $message) ? exit('Votre message a été envoyé avec succès !') : exit("Erreur d\'envoi de l\'email.");
// // تحضير البريد
// $payload = [
//     'personalizations' => [[
//         'to' => [[ 'email' => $config['to']['email'] ]],
//         'subject' => 'Nouveau message depuis le formulaire',
//     ]],
//     'from' => [
//         'email' => $config['from']['email'],
//         'name'  => $config['from']['name'],
//     ],
//     'reply_to' => [
//         'email' => $email, // البريد الذي كتبه المستخدم
//         'name'  => $name,
//     ],
//     'content' => [[
//         'type' => 'text/plain',
//         'value' => "Nom : $name\nEmail : $email\n\nMessage :\n$message",
//     ]],
// ];

// // إرسال البريد عبر SendGrid
// $ch = curl_init('https://api.sendgrid.com/v3/mail/send');
// curl_setopt($ch, CURLOPT_POST, true);
// curl_setopt($ch, CURLOPT_HTTPHEADER, [
//     'Authorization: Bearer ' . $config['sendgrid']['api_key'],
//     'Content-Type: application/json',
// ]);
// curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// $responseBody = curl_exec($ch);
// $curlErr      = curl_error($ch);
// $httpCode     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
// curl_close($ch);

// if ($curlErr) {
//     http_response_code(500);
//     exit('Erreur d\'envoi: ' . $curlErr);
// }

// if ($httpCode === 202) {
//     exit('Votre message a été envoyé avec succès !');
// } else {
//     http_response_code(500);
//     exit("Erreur SendGrid (HTTP $httpCode): $responseBody");
// }
