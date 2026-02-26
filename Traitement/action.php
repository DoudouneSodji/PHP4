<?php
require_once "requete.php";

// CRUD NIVEAUX

if (isset($_POST['ajoutNiveau'])) {
    extract($_POST);
    if ($a_faire == "modifier") {
        if (editNiveau($id, $nom_niveau)) {
             header("Location: http://localhost/gestion_academique/?page=indexNiveau");
            exit;
        }
    } else {
        if (addNiveau($nom_niveau)) {
             header("Location: http://localhost/gestion_academique/?page=indexNiveau");
            exit;
        }
    }
}

if (isset($_GET['idNiveauSup'])) {
    if (deleteNiveau($_GET['idNiveauSup'])) {
        header("Location: http://localhost/gestion_academique/?page=indexNiveau");
        exit;
    }
}


// CRUD CLASSES


if (isset($_POST['ajoutClasse'])) {
    extract($_POST);
    if ($a_faire == "modifier") {
        if (editClasse($id, $nom_classe, $id_niveau)) {
            header("Location: http://localhost/gestion_academique/?page=indexClasse");
            exit;
        }
    } else {
        if (addClasse($nom_classe, $id_niveau)) {
             header("Location: http://localhost/gestion_academique/?page=indexClasse");
            exit;
        }
    }
}

if (isset($_GET['idClasseSup'])) {
    if (deleteClasse($_GET['idClasseSup'])) {
        header("Location: http://localhost/gestion_academique/?page=indexClasse");
        exit;
    }
}


// CRUD ÉTUDIANTS


if (isset($_POST['ajoutEtudiant'])) {
    extract($_POST);
    if ($a_faire == "modifier") {
        if (editEtudiant($id, $matricule, $prenom, $nom, $date_naissance, $id_classe)) {
            header("Location: http://localhost/gestion_academique/?page=indexEtud");
             
            exit;
        }
    } else {
         $matricule = genererMatricule($id_classe);
        if (addEtudiant($matricule, $prenom, $nom, $date_naissance, $id_classe)) {
            header("Location: http://localhost/gestion_academique/?page=indexEtud");
            exit;
        }
    }
}

if (isset($_GET['idEtudiantSup'])) {
    if (deleteEtudiant($_GET['idEtudiantSup'])) {
        header("Location: http://localhost/gestion_academique/?page=indexEtud");
        exit;
    }
}


// CRUD MODULES


if (isset($_POST['ajoutModule'])) {
    extract($_POST);
    if ($a_faire == "modifier") {
        if (editModule($id, $code_module, $nom_module, $description)) {
            header("Location: http://localhost/gestion_academique/?page=indexMod");
            exit;
        }
    } else {
        if (addModule($code_module, $nom_module, $description)) {
           header("Location: http://localhost/gestion_academique/?page=indexMod");
            exit;
        }
    }
}

if (isset($_GET['idModuleSup'])) {
    if (deleteModule($_GET['idModuleSup'])) {
       header("Location: http://localhost/gestion_academique/?page=indexMod");
        exit;
    }
}


// CRUD ÉVALUATIONS (NOTES)


if (isset($_POST['ajoutEvaluation'])) {
    extract($_POST);
    if ($a_faire == "modifier") {
        if (editEvaluation($id, $id_etudiant, $id_module, $type_evaluation, $note)) {
          header("Location: http://localhost/gestion_academique/?page=indexEval");
            exit;
        }
    } else {
        if (addEvaluation($id_etudiant, $id_module, $type_evaluation, $note)) {
            header("Location: http://localhost/gestion_academique/?page=indexEval");
            exit;
        }
    }
}

if (isset($_GET['idEvaluationSup'])) {
    if (deleteEvaluation($_GET['idEvaluationSup'])) {
         header("Location: http://localhost/gestion_academique/?page=indexEval");
        exit;
    }
}



// GESTION MODULES-CLASSES



if (isset($_POST['ajoutModuleClasse'])) {
    extract($_POST);
    if (addModuleToClasse($id_classe, $id_module)) {
        header("Location: http://localhost/gestion_academique/?page=gestionModulesClasses");
        exit;
    } else {
        header("Location: http://localhost/gestion_academique/?page=gestionModulesClasses");
        exit;
    }
}


if (isset($_GET['retirerModule'])) {
    if (removeModuleFromClasse($_GET['id_classe'], $_GET['id_module'])) {
        header("Location: http://localhost/gestion_academique/?page=gestionModulesClasses");
        exit;
    }
}


?>