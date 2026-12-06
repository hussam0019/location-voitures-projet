<?php
session_start();
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $license = trim($_POST['driving_license_number'] ?? '');
    $passwordConfirm = $_POST['password_confirm'] ?? '';
    $termsAccepted = isset($_POST['terms']);

    if ($name === '' || $email === '' || $phone === '' || $license === '' || $password === '') {
    $error = 'Veuillez remplir tous les champs.';
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse email invalide.';
    } else if (strlen($password) < 8) {
        $error = 'Le mot de passe doit contenir au moins 8 caractères.';
    } else if ($password !== $passwordConfirm) {
        $error = 'Les mots de passe ne correspondent pas.';
    } else if (!$termsAccepted) {
        $error = 'Veuillez accepter les conditions générales.';
    }

    if ($error !== '') {
    header('Location: ../../html/register.html?error=' . urlencode($error));
    exit;
    }

    $_SESSION['id'] = 1;
    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;
    $_SESSION['is_owner'] = false;
    header('Location: ../../html/catalogue.html');
    exit;
}
?>