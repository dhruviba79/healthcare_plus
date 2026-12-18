
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$allowedLanguages = ['en', 'gu', 'hi'];

if (isset($_GET['lang'])) {
    $selectedLanguage = $_GET['lang'];

    if (in_array($selectedLanguage, $allowedLanguages, true)) {
        $_SESSION['site_language'] = $selectedLanguage;
    }
}

$currentLanguage = $_SESSION['site_language'] ?? 'en';

$languageFile = __DIR__ . '/../languages/' . $currentLanguage . '.php';

$translations = require $languageFile;

// Translation helper
function t($key) {
    global $translations;

    return htmlspecialchars(
        $translations[$key] ?? $key,
        ENT_QUOTES,
        'UTF-8'
    );
}
