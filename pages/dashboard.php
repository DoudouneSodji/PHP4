<?php 
/**
 * ========================================
 * TABLEAU DE BORD / DASHBOARD
 * Fichier : pages/dashboard.php
 * ========================================
 */

// Récupérer les statistiques générales
$stats = getStatistiquesGenerales();
$stats_statut = getStatistiquesParStatut();
$etudiants_stats = getStatistiquesEtudiants();
?>

<h1 class="text-center mb-4">Tableau de Bord - Gestion Académique</h1>

<!-- ========================================
     STATISTIQUES GLOBALES
     ======================================== -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary shadow">
            <div class="card-body text-center">
             
                <h2 class="mb-0"><?= $stats['nb_niveaux'] ?></h2>
                <p class="mb-0">Niveaux</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success shadow">
            <div class="card-body text-center">
                
                <h2 class="mb-0"><?= $stats['nb_classes'] ?></h2>
                <p class="mb-0">Classes</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info shadow">
            <div class="card-body text-center">
                
                <h2 class="mb-0"><?= $stats['nb_etudiants'] ?></h2>
                <p class="mb-0">Étudiants</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning shadow">
            <div class="card-body text-center">
               
                <h2 class="mb-0"><?= $stats['nb_modules'] ?></h2>
                <p class="mb-0">Modules</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card text-white bg-secondary shadow">
            <div class="card-body text-center">
               
                <h2 class="mb-0"><?= $stats['nb_evaluations'] ?></h2>
                <p class="mb-0">Évaluations Enregistrées</p>
            </div>
        </div>
    </div>
</div>

<!-- ========================================
     RÉPARTITION DES ÉTUDIANTS PAR STATUT
     ======================================== -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"> Répartition des Étudiants par Statut</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-body">
                                
                                <h2 class="text-success"><?= $stats_statut['Admis'] ?></h2>
                                <h5>Admis</h5>
                                <p class="text-muted mb-0">Moyenne ≥ 10</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-warning">
                            <div class="card-body">
                               
                                <h2 class="text-warning"><?= $stats_statut['Ajourné'] ?></h2>
                                <h5>Ajournés</h5>
                                <p class="text-muted mb-0">5 ≤ Moyenne < 10</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-danger">
                            <div class="card-body">
                              
                                <h2 class="text-danger"><?= $stats_statut['Exclu'] ?></h2>
                                <h5>Exclus</h5>
                                <p class="text-muted mb-0">Moyenne < 5</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================
     NOMBRE D'ÉTUDIANTS PAR NIVEAU
     ======================================== -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"> Répartition des Étudiants par Niveau</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($stats['etudiants_par_niveau'] as $epn): ?>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center border-info">
                                <div class="card-body">
                                    <h5 class="text-primary"><?= htmlspecialchars($epn['nom_niveau']) ?></h5>
                                    <h2 class="text-success"><?= $epn['nb'] ?></h2>
                                    <p class="text-muted mb-0">étudiant(s)</p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================
     LISTE COMPLÈTE DES ÉTUDIANTS AVEC STATUT
     ======================================== -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"> Liste des Étudiants avec Statut</h5>
            </div>
            <div class="card-body">
                
               
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered table-sm" id="tableEtudiants">
                        <thead class="table-dark">
                            <tr>
                                <th>Matricule</th>
                                <th>Nom Complet</th>
                                <th>Classe</th>
                                <th>Niveau</th>
                                <th>Moyenne</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($etudiants_stats as $es): ?>
                                <?php 
                                    $badge_statut = 'secondary';
                                    if ($es['statut'] == 'Admis') $badge_statut = 'success';
                                    elseif ($es['statut'] == 'Ajourné') $badge_statut = 'warning';
                                    elseif ($es['statut'] == 'Exclu') $badge_statut = 'danger';
                                    
                                    $badge_moyenne = 'secondary';
                                    if ($es['moyenne'] >= 10) $badge_moyenne = 'success';
                                    elseif ($es['moyenne'] >= 5) $badge_moyenne = 'warning';
                                    else $badge_moyenne = 'danger';
                                ?>
                                <tr data-statut="<?= $es['statut'] ?>">
                                    <td><small><?= htmlspecialchars($es['matricule']) ?></small></td>
                                    <td><strong><?= htmlspecialchars($es['prenom'] . ' ' . $es['nom']) ?></strong></td>
                                    <td><?= htmlspecialchars($es['nom_classe']) ?></td>
                                    <td><span class="badge bg-primary"><?= htmlspecialchars($es['nom_niveau']) ?></span></td>
                                    <td>
                                        <span class="badge bg-<?= $badge_moyenne ?>">
                                            <?= $es['moyenne'] ? number_format($es['moyenne'], 2) : '00' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $badge_statut ?>">
                                            <?= htmlspecialchars($es['statut']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- ========================================
     MEILLEURS ÉTUDIANTS PAR CLASSE
     ======================================== -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"></i> Meilleurs Étudiants par Classe</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php 
                    foreach ($classes as $cl): 
                        $meilleur = getMeilleurEtudiantClasse($cl['id_classe']);
                        if ($meilleur):
                    ?>
                        <div class="col-md-4 mb-3">
                            <div class="card border-success">
                                <div class="card-body">
                                    <h6 class="text-primary mb-2">
                                        <?= htmlspecialchars($cl['nom_niveau'] . ' - ' . $cl['nom_classe']) ?>
                                    </h6>
                                    <p class="mb-1">
                                        <strong><?= htmlspecialchars($meilleur['prenom'] . ' ' . $meilleur['nom']) ?></strong>
                                    </p>
                                    <p class="mb-0">
                                        <small class="text-muted"><?= htmlspecialchars($meilleur['matricule']) ?></small>
                                    </p>
                                    <h4 class="text-success mb-0 mt-2">
                                        <?= number_format($meilleur['moyenne']) ?>/20
                                    </h4>
                                </div>
                            </div>
                        </div>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
