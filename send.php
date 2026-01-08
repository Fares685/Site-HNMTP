<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
header("Location: contact.php");
exit;
}

// Sécurisation basique
function clean($data) {
return htmlspecialchars(trim($data));
}

$nom = clean($_POST["Nom"] ?? "");
$tel = clean($_POST["Téléphone"] ?? "");
$email = clean($_POST["Email"] ?? "");
$type = clean($_POST["Type de projet"] ?? "");
$localisation = clean($_POST["Localisation"] ?? "");
$messageClient = clean($_POST["Message"] ?? "");

// Email de réception
$to = "contact@hnmtp.com";
$subject = "Nouvelle demande de devis – HNMTP";

$message = "
Nouvelle demande de devis HNMTP

Nom : $nom
Téléphone : $tel
Email : $email
Type de projet : $type
Localisation : $localisation

Message :
$messageClient
";

$headers = "From: site@hnmtp.com\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8";

// Envoi
mail($to, $subject, $message, $headers);

// Redirection après envoi
header("Location: merci.html");
exit;
?>