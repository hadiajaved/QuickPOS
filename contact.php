<?php
/**
 * Contact-form handler (POST only).
 *
 * Invalid input  -> store errors + old input in the session, redirect back to the form.
 * Valid input    -> simulate a successful submission, redirect to thank-you.php.
 * No database or real email is used (per project brief).
 */

declare(strict_types=1);

session_start();
require __DIR__ . '/includes/validation.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: index.php#contact', true, 303);
    exit;
}

// Honeypot: real users never fill this hidden field.
if (!empty($_POST['website'])) {
    header('Location: thank-you.php', true, 303);
    exit;
}

$errors = validate_contact($_POST);
$data   = normalize_contact_input($_POST);

if ($errors !== []) {
    $_SESSION['contact_errors'] = $errors;
    $_SESSION['contact_old']    = $data;
    header('Location: index.php#contact', true, 303);
    exit;
}

// Simulated success: keep only the first name for a personalised thank-you.
$_SESSION['contact_success_name'] = strtok($data['name'], ' ') ?: $data['name'];
header('Location: thank-you.php', true, 303);
exit;
