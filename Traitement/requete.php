<?php

include_once "db.php";

// CRUD NIVEAUX

// Lister tous les niveaux
function getNiveaux() {
    global $pdo;
    $req = "SELECT * FROM niveaux ORDER BY nom_niveau";
    $exe = $pdo->query($req);
    return $exe->fetchAll();
}

// Ajouter un niveau
function addNiveau($nom_niveau) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO niveaux(nom_niveau) VALUES(?)");
    return $stmt->execute([$nom_niveau]);
}

// Modifier un niveau
function editNiveau($id, $nom_niveau) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE niveaux SET nom_niveau=? WHERE id_niveau=?");
    return $stmt->execute([$nom_niveau, $id]);
}

// Supprimer un niveau
function deleteNiveau($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM niveaux WHERE id_niveau=?");
    return $stmt->execute([$id]);
}

// Trouver un niveau par ID (pour modification)
function findNiveauById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM niveaux WHERE id_niveau=?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}


// CRUD CLASSES


// Lister toutes les classes
function getClasses() {
    global $pdo;
    $req = "SELECT c.*, n.nom_niveau, COUNT(e.id_etudiant) AS nb_etudiants 
            FROM classes c
            LEFT JOIN niveaux n ON c.id_niveau = n.id_niveau
            LEFT JOIN etudiants e ON e.id_classe = c.id_classe
            GROUP BY c.id_classe";
    $exe = $pdo->query($req);
    return $exe->fetchAll();
}

// Ajouter une classe
function addClasse($nom_classe, $id_niveau) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO classes(nom_classe, id_niveau) VALUES(?,?)");
    return $stmt->execute([$nom_classe, $id_niveau]);
}

// Modifier une classe
function editClasse($id, $nom_classe, $id_niveau) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE classes SET nom_classe=?, id_niveau=? WHERE id_classe=?");
    return $stmt->execute([$nom_classe, $id_niveau, $id]);
}

// Supprimer une classe
function deleteClasse($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM classes WHERE id_classe=?");
    return $stmt->execute([$id]);
}

// Trouver une classe par ID (pour modification)
function findClasseById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT c.*, n.nom_niveau 
                          FROM classes c 
                          INNER JOIN niveaux n ON c.id_niveau = n.id_niveau 
                          WHERE c.id_classe=?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}


// CRUD ÉTUDIANTS


// Lister tous les étudiants
function getEtudiants() {
    global $pdo;
    $req = "SELECT e.*, c.nom_classe, n.nom_niveau 
            FROM etudiants e 
            INNER JOIN classes c ON e.id_classe = c.id_classe 
            INNER JOIN niveaux n ON c.id_niveau = n.id_niveau 
            ORDER BY e.nom, e.prenom";
    $exe = $pdo->query($req);
    return $exe->fetchAll();
}

// Ajouter un étudiant
function addEtudiant($matricule, $prenom, $nom, $date_naissance, $id_classe) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO etudiants(matricule, prenom, nom, date_naissance, id_classe) 
                          VALUES(?,?,?,?,?)");
    return $stmt->execute([$matricule, $prenom, $nom, $date_naissance, $id_classe]);
}

// Modifier un étudiant
function editEtudiant($id, $matricule, $prenom, $nom, $date_naissance, $id_classe) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE etudiants SET matricule=?, prenom=?, nom=?, date_naissance=?, id_classe=? 
                          WHERE id_etudiant=?");
    return $stmt->execute([$matricule, $prenom, $nom, $date_naissance, $id_classe, $id]);
}

// Supprimer un étudiant
function deleteEtudiant($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id_etudiant=?");
    return $stmt->execute([$id]);
}

// Trouver un étudiant par ID (pour modification)
function findEtudiantById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT e.*, c.nom_classe, n.nom_niveau 
                          FROM etudiants e 
                          INNER JOIN classes c ON e.id_classe = c.id_classe 
                          INNER JOIN niveaux n ON c.id_niveau = n.id_niveau 
                          WHERE e.id_etudiant=?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}


// CRUD MODULES


// Lister tous les modules
function getModules() {
    global $pdo;
    $req = "SELECT * FROM modules ORDER BY nom_module";
    $exe = $pdo->query($req);
    return $exe->fetchAll();
}

// Ajouter un module
function addModule($code_module, $nom_module, $description = '') {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO modules(code_module, nom_module, description) VALUES(?,?,?)");
    return $stmt->execute([$code_module, $nom_module, $description]);
}

// Modifier un module
function editModule($id, $code_module, $nom_module, $description) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE modules SET code_module=?, nom_module=?, description=? WHERE id_module=?");
    return $stmt->execute([$code_module, $nom_module, $description, $id]);
}

// Supprimer un module
function deleteModule($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM modules WHERE id_module=?");
    return $stmt->execute([$id]);
}

// Trouver un module par ID (pour modification)
function findModuleById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM modules WHERE id_module=?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}


// CRUD ÉVALUATIONS (NOTES)


// Lister toutes les évaluations
function getEvaluations() {
    global $pdo;
    $req = "SELECT ev.*, e.matricule, e.prenom, e.nom, m.code_module, m.nom_module 
            FROM evaluations ev 
            INNER JOIN etudiants e ON ev.id_etudiant = e.id_etudiant 
            INNER JOIN modules m ON ev.id_module = m.id_module 
            ORDER BY ev.id_evaluation DESC";
    $exe = $pdo->query($req);
    return $exe->fetchAll();
}

// Ajouter une évaluation
function addEvaluation($id_etudiant, $id_module, $type_evaluation, $note) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO evaluations(id_etudiant, id_module, type_evaluation, note) 
                          VALUES(?,?,?,?)");
    return $stmt->execute([$id_etudiant, $id_module, $type_evaluation, $note]);
}

// Modifier une évaluation
function editEvaluation($id, $id_etudiant, $id_module, $type_evaluation, $note) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE evaluations SET id_etudiant=?, id_module=?, type_evaluation=?, note=? 
                          WHERE id_evaluation=?");
    return $stmt->execute([$id_etudiant, $id_module, $type_evaluation, $note, $id]);
}

// Supprimer une évaluation
function deleteEvaluation($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM evaluations WHERE id_evaluation=?");
    return $stmt->execute([$id]);
}

// Trouver une évaluation par ID (pour modification)
function findEvaluationById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT ev.*, e.matricule, e.prenom, e.nom, m.code_module, m.nom_module 
                          FROM evaluations ev 
                          INNER JOIN etudiants e ON ev.id_etudiant = e.id_etudiant 
                          INNER JOIN modules m ON ev.id_module = m.id_module 
                          WHERE ev.id_evaluation=?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}



// CALCULS 

function calculerMoyenneEtudiant($id_etudiant) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT AVG(note) as moyenne 
                          FROM evaluations 
                          WHERE id_etudiant=? 
                          AND type_evaluation IN ('Devoir', 'Examen')");
    $stmt->execute([$id_etudiant]);
    $result = $stmt->fetch();
    return $result['moyenne'] ? round($result['moyenne'], 2) : 0;
}

function calculerMoyenneClasse($id_classe) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT AVG(ev.note) as moyenne 
                          FROM evaluations ev 
                          INNER JOIN etudiants e ON ev.id_etudiant = e.id_etudiant 
                          WHERE e.id_classe=? 
                          AND ev.type_evaluation IN ('Devoir', 'Examen')");
    $stmt->execute([$id_classe]);
    $result = $stmt->fetch();
    return $result['moyenne'] ? round($result['moyenne'], 2) : 0;
}

function getMeilleurEtudiantClasse($id_classe) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT e.id_etudiant, e.matricule, e.prenom, e.nom, 
                          AVG(ev.note) as moyenne 
                          FROM etudiants e 
                          INNER JOIN evaluations ev ON e.id_etudiant = ev.id_etudiant 
                          WHERE e.id_classe=? 
                          AND ev.type_evaluation IN ('Devoir', 'Examen')
                          GROUP BY e.id_etudiant 
                          ORDER BY moyenne DESC 
                          LIMIT 1");
    $stmt->execute([$id_classe]);
    return $stmt->fetch();
}

function getMeilleurEtudiantNiveau($id_niveau) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT e.id_etudiant, e.matricule, e.prenom, e.nom, 
                          c.nom_classe,
                          AVG(ev.note) as moyenne 
                          FROM etudiants e 
                          INNER JOIN classes c ON e.id_classe = c.id_classe
                          INNER JOIN evaluations ev ON e.id_etudiant = ev.id_etudiant 
                          WHERE c.id_niveau=? 
                          AND ev.type_evaluation IN ('Devoir', 'Examen')
                          GROUP BY e.id_etudiant 
                          ORDER BY moyenne DESC 
                          LIMIT 1");
    $stmt->execute([$id_niveau]);
    return $stmt->fetch();
}

function getEtudiantsAuDessusMoyenneClasse($id_classe) {
    global $pdo;
    
  
    $moyenne_classe = calculerMoyenneClasse($id_classe);

    $stmt = $pdo->prepare("SELECT e.*, 
                          AVG(ev.note) as moyenne_etudiant
                          FROM etudiants e 
                          INNER JOIN evaluations ev ON e.id_etudiant = ev.id_etudiant 
                          WHERE e.id_classe = ? 
                          AND ev.type_evaluation IN ('Devoir', 'Examen')
                          GROUP BY e.id_etudiant 
                          HAVING moyenne_etudiant > ?
                          ORDER BY moyenne_etudiant DESC");
    $stmt->execute([$id_classe, $moyenne_classe]);
    return $stmt->fetchAll();
}

function getStatistiquesEtudiants() {
    global $pdo;
    
    $req = "SELECT 
                e.id_etudiant,
                e.matricule,
                e.prenom,
                e.nom,
                c.nom_classe,
                n.nom_niveau,
                AVG(ev.note) as moyenne,
                CASE 
                    WHEN AVG(ev.note) >= 10 THEN 'Admis'
                    WHEN AVG(ev.note) >= 5 AND AVG(ev.note) < 10 THEN 'Ajourné'
                    WHEN AVG(ev.note) < 5 THEN 'Exclu'
                    ELSE 'Sans note'
                END as statut
            FROM etudiants e
            INNER JOIN classes c ON e.id_classe = c.id_classe
            INNER JOIN niveaux n ON c.id_niveau = n.id_niveau
            LEFT JOIN evaluations ev ON e.id_etudiant = ev.id_etudiant 
                AND ev.type_evaluation IN ('Devoir', 'Examen')
            GROUP BY e.id_etudiant
            ORDER BY moyenne DESC";
    
    $exe = $pdo->query($req);
    return $exe->fetchAll();
}

function getStatistiquesParStatut() {
    global $pdo;
    
    $all_stats = getStatistiquesEtudiants();
    
    $stats = [
        'Admis' => 0,
        'Ajourné' => 0,
        'Exclu' => 0,
        'Sans note' => 0
    ];
    
    foreach ($all_stats as $etud) {
        $stats[$etud['statut']]++;
    }
    
    return $stats;
}


function getStatistiquesGenerales() {
    global $pdo;
    
    $stats = [];
    
    // Nombre total de niveaux
    $stmt = $pdo->query("SELECT COUNT(*) as nb FROM niveaux");
    $stats['nb_niveaux'] = $stmt->fetch()['nb'];
    
    // Nombre total de classes
    $stmt = $pdo->query("SELECT COUNT(*) as nb FROM classes");
    $stats['nb_classes'] = $stmt->fetch()['nb'];
    
    // Nombre total d'étudiants
    $stmt = $pdo->query("SELECT COUNT(*) as nb FROM etudiants");
    $stats['nb_etudiants'] = $stmt->fetch()['nb'];
    
    // Nombre total de modules
    $stmt = $pdo->query("SELECT COUNT(*) as nb FROM modules");
    $stats['nb_modules'] = $stmt->fetch()['nb'];
    
    // Nombre total d'évaluations
    $stmt = $pdo->query("SELECT COUNT(*) as nb FROM evaluations");
    $stats['nb_evaluations'] = $stmt->fetch()['nb'];
    
    // Nombre d'étudiants par niveau
    $stmt = $pdo->query("SELECT n.nom_niveau, COUNT(e.id_etudiant) as nb 
                        FROM niveaux n 
                        LEFT JOIN classes c ON n.id_niveau = c.id_niveau 
                        LEFT JOIN etudiants e ON c.id_classe = e.id_classe 
                        GROUP BY n.id_niveau 
                        ORDER BY n.nom_niveau");
    $stats['etudiants_par_niveau'] = $stmt->fetchAll();
    
    return $stats;
}


function niveauSansClasse($id_niveau) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) as nb FROM classes WHERE id_niveau=?");
    $stmt->execute([$id_niveau]);
    $result = $stmt->fetch();
    return $result['nb'] == 0;
}


// GESTION MODULES <-> CLASSES (Many-to-Many)

function getModulesParClasse($id_classe) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT m.* 
                          FROM modules m 
                          INNER JOIN classe_module cm ON m.id_module = cm.id_module 
                          WHERE cm.id_classe=? 
                          ORDER BY m.nom_module");
    $stmt->execute([$id_classe]);
    return $stmt->fetchAll();
}


function addModuleToClasse($id_classe, $id_module) {
    global $pdo;
    
    // Vérifier si l'association existe déjà
    $check = $pdo->prepare("SELECT COUNT(*) as nb FROM classe_module 
                           WHERE id_classe=? AND id_module=?");
    $check->execute([$id_classe, $id_module]);
    $result = $check->fetch();
    
    if ($result['nb'] > 0) {
        return false; // Déjà associé
    }
    
    $stmt = $pdo->prepare("INSERT INTO classe_module(id_classe, id_module) VALUES(?,?)");
    return $stmt->execute([$id_classe, $id_module]);
}


function removeModuleFromClasse($id_classe, $id_module) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM classe_module WHERE id_classe=? AND id_module=?");
    return $stmt->execute([$id_classe, $id_module]);
}


function getClassesParModule($id_module) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT c.*, n.nom_niveau 
                          FROM classes c 
                          INNER JOIN niveaux n ON c.id_niveau = n.id_niveau
                          INNER JOIN classe_module cm ON c.id_classe = cm.id_classe 
                          WHERE cm.id_module=? 
                          ORDER BY n.nom_niveau, c.nom_classe");
    $stmt->execute([$id_module]);
    return $stmt->fetchAll();
}

function getDonneesCompletesEtudiant($id_etudiant) {
    global $pdo;
    
    // Infos générales de l'étudiant
    $stmt = $pdo->prepare("SELECT e.*, c.nom_classe, n.nom_niveau 
                          FROM etudiants e 
                          INNER JOIN classes c ON e.id_classe = c.id_classe 
                          INNER JOIN niveaux n ON c.id_niveau = n.id_niveau 
                          WHERE e.id_etudiant=?");
    $stmt->execute([$id_etudiant]);
    $etudiant = $stmt->fetch();
    
    if (!$etudiant) {
        return null;
    }
    
    // Notes par module
    $stmt = $pdo->prepare("SELECT m.code_module, m.nom_module, 
                          ev.type_evaluation, ev.note 
                          FROM evaluations ev 
                          INNER JOIN modules m ON ev.id_module = m.id_module 
                          WHERE ev.id_etudiant=? 
                          ORDER BY m.nom_module, ev.type_evaluation");
    $stmt->execute([$id_etudiant]);
    $notes = $stmt->fetchAll();
    
    // Regrouper les notes par module
    $notes_par_module = [];
    foreach ($notes as $note) {
        $module = $note['code_module'];
        if (!isset($notes_par_module[$module])) {
            $notes_par_module[$module] = [
                'nom_module' => $note['nom_module'],
                'notes' => []
            ];
        }
        $notes_par_module[$module]['notes'][] = [
            'type' => $note['type_evaluation'],
            'note' => $note['note']
        ];
    }
    
    // Calculer la moyenne de chaque module
    foreach ($notes_par_module as $code => &$module) {
        $total = 0;
        $nb_notes = 0;
        foreach ($module['notes'] as $n) {
            // Exclure les TP du calcul de moyenne
            if ($n['type'] != 'TP') {
                $total += $n['note'];
                $nb_notes++;
            }
        }
        $module['moyenne'] = $nb_notes > 0 ? round($total / $nb_notes, 2) : 0;
    }
    
    // Calculer la moyenne générale
    $moyenne_generale = calculerMoyenneEtudiant($id_etudiant);
    
    // Déterminer le statut
    $statut = 'Sans note';
    if ($moyenne_generale >= 10) {
        $statut = 'Admis';
    } elseif ($moyenne_generale >= 5) {
        $statut = 'Ajourné';
    } elseif ($moyenne_generale > 0) {
        $statut = 'Exclu';
    }
    
    return [
        'etudiant' => $etudiant,
        'notes_par_module' => $notes_par_module,
        'moyenne_generale' => $moyenne_generale,
        'statut' => $statut
    ];
}

function getStatistiquesClasse($id_classe) {
    global $pdo;
    
    // Moyenne de la classe
    $moyenne_classe = calculerMoyenneClasse($id_classe);
    
    // Meilleur étudiant de la classe
    $meilleur = getMeilleurEtudiantClasse($id_classe);
    
    // Nombre d'étudiants dans la classe
    $stmt = $pdo->prepare("SELECT COUNT(*) as nb FROM etudiants WHERE id_classe=?");
    $stmt->execute([$id_classe]);
    $nb_etudiants = $stmt->fetch()['nb'];
    
    return [
        'moyenne_classe' => $moyenne_classe,
        'meilleur_etudiant' => $meilleur,
        'nb_etudiants' => $nb_etudiants
    ];
}
function genererMatricule($id_classe) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT n.nom_niveau FROM classes c 
                           INNER JOIN niveaux n ON c.id_niveau = n.id_niveau 
                           WHERE c.id_classe = ?");
    $stmt->execute([$id_classe]);
    $result = $stmt->fetch();
    $niveau = strtolower(str_replace(' ', '', $result['nom_niveau']));
    $annee  = date('Y');
    if ($niveau == 'licence1') $prefixe = 'L1CJ';
    if ($niveau == 'licence2') $prefixe = 'L2CJ';
    if ($niveau == 'licence3') $prefixe = 'L3CS';
    if ($niveau == 'master1')  $prefixe = 'M1CS';
    if ($niveau == 'master2')  $prefixe = 'M2CS';
    $last        = $pdo->query("SELECT MAX(id_etudiant) as last_id FROM etudiants")->fetch();
    $prochain_id = ($last['last_id'] ?? 0) + 1;
    return $prefixe . '-' . $annee . '-' . $prochain_id;
}
?>