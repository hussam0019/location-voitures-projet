<?php
session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Veuillez remplir tous les champs.';
    } elseif ($email === 'autoloc@loc.ma' && $password === 'client123') {
        $_SESSION['id'] = 1;
        $_SESSION['email'] = $email;

        header('Location: ../../html/catalogue.html');
        exit;
    } elseif ($email === 'salma@autoloc.ma' && $password === '123456') {
        $_SESSION['id'] = 2;
        $_SESSION['email'] = $email;

        header('Location: ../../html/catalogue.html');
        exit;
    } else {
        $error = 'Email ou mot de passe incorrect.';
    }

    if ($error !== '') {
        header('Location: ../../html/login.html?error=' . urlencode($error));
        exit;
    }
} else {
    header('Location: ../../html/login.html');
    exit;
}
