<?php
// includes/config.php - Vérifie que ces fonctions existent

/**
 * Vérifie si l'utilisateur est connecté
 */
function est_connecte() {
    return isset($_SESSION['utilisateur_id']);
}

/**
 * Vérifie si l'utilisateur est administrateur
 */
function est_admin() {
    return isset($_SESSION['utilisateur_role']) && $_SESSION['utilisateur_role'] === 'admin';
}

/**
 * Redirige vers une URL
 */
function rediriger($url) {
    header("Location: $url");
    exit;
}

/**
 * Échappe les données pour l'affichage (XSS)
 */
function e($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}