<?php 
$dossierpublic = "public/";

$niveau_a_modifier = false;
$classe_a_modifier = false;
$etudiant_a_modifier = false;
$module_a_modifier = false;
$evaluation_a_modifier = false;

include_once "includes/header.php";
include_once "includes/navbar.php";
include_once "includes/sidebar.php";
require_once "Traitement/requete.php";



$niveaux = getNiveaux();
$classes = getClasses();
$etudiants = getEtudiants();
$modules = getModules();
$evaluations = getEvaluations();

// Vérifier si on doit modifier un niveau
if (isset($_GET['idNiveauModif'])) {
    $niveau_a_modifier = findNiveauById($_GET['idNiveauModif']);
}

// Vérifier si on doit modifier une classe
if (isset($_GET['idClasseModif'])) {
    $classe_a_modifier = findClasseById($_GET['idClasseModif']);
}

// Vérifier si on doit modifier un étudiant
if (isset($_GET['idEtudiantModif'])) {
    $etudiant_a_modifier = findEtudiantById($_GET['idEtudiantModif']);
}

// Vérifier si on doit modifier un module
if (isset($_GET['idModuleModif'])) {
    $module_a_modifier = findModuleById($_GET['idModuleModif']);
}

// Vérifier si on doit modifier une évaluation
if (isset($_GET['idEvaluationModif'])) {
    $evaluation_a_modifier = findEvaluationById($_GET['idEvaluationModif']);
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

if (file_exists("pages/$page.php")) {
    include_once "pages/$page.php";
} else {
    include_once "pages/erreur404.php";
}

include_once "includes/footer.php";
?>