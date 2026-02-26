<?php 

$stats_etudiants = getStatistiquesEtudiants();
$stats_statut = getStatistiquesParStatut();
?>

<h1 class="text-center mb-4"> Moyennes et Statistiques</h1>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-success shadow">
            <div class="card-body text-center">
                <h1 class="display-10"><?= $stats_statut['Admis'] ?></h1>
                <h5>Admis</h5>
                <p class="mb-0">Moyenne ≥ 10</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card text-white bg-warning shadow">
            <div class="card-body text-center">
                <h1 class="display-10"><?= $stats_statut['Ajourné'] ?></h1>
                <h5> Ajournés</h5>
                <p class="mb-0">5 ≤ Moyenne < 10</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card text-white bg-danger shadow">
            <div class="card-body text-center">
                <h1 class="display-10"><?= $stats_statut['Exclu'] ?></h1>
                <h5> Exclus</h5>
                <p class="mb-0">Moyenne < 5</p>
            </div>
        </div>
    </div>
</div>


<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"> Meilleurs Étudiants par Niveau</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($niveaux as $niv): ?>
                        <?php $meilleur = getMeilleurEtudiantNiveau($niv['id_niveau']); ?>
                        <?php if ($meilleur): ?>
                            <div class="col-md-3 mb-3">
                                <div class="card text-center border-success">
                                    <div class="card-body">
                                        <h6 class="text-primary"><?= htmlspecialchars($niv['nom_niveau']) ?></h6>
                                        <p class="mb-1">
                                            <strong><?= htmlspecialchars($meilleur['prenom'] . ' ' . $meilleur['nom']) ?></strong>
                                        </p>
                                        <p class="mb-1">
                                            <small><?= htmlspecialchars($meilleur['nom_classe']) ?></small>
                                        </p>
                                        <h3 class="text-success mb-0">
                                            <?= number_format($meilleur['moyenne'], 2) ?>/20
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!--
     //MEILLEURS ÉTUDIANTS PAR CLASSE
     -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"> Meilleurs Étudiants par Classe</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($classes as $cl): ?>
                        <?php $meilleur = getMeilleurEtudiantClasse($cl['id_classe']); ?>
                        <?php if ($meilleur): ?>
                            <div class="col-md-4 mb-3">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h6 class="text-primary">
                                            <?= htmlspecialchars($cl['nom_niveau'] . ' - ' . $cl['nom_classe']) ?>
                                        </h6>
                                        <p class="mb-1">
                                            <strong><?= htmlspecialchars($meilleur['prenom'] . ' ' . $meilleur['nom']) ?></strong>
                                        </p>
                                        <p class="mb-0">
                                            <span class="badge bg-success">
                                                <?= number_format($meilleur['moyenne'], 2) ?>/20
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"> Liste Complète des Étudiants avec Moyennes</h5>
            </div>
            <div class="card-body">
               
                
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-sm" id="tableMoyennes">
                        <thead class="table-dark">
                            <tr>
                                <th>Matricule</th>
                                <th>Nom Complet</th>
                                <th>Classe</th>
                                <th>Niveau</th>
                                <th>Moyenne</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats_etudiants as $et): ?>
                                <?php 
                                    $badge_moyenne = 'secondary';
                                    if ($et['moyenne'] >= 10) $badge_moyenne = 'success';
                                    elseif ($et['moyenne'] >= 5) $badge_moyenne = 'warning';
                                    else $badge_moyenne = 'danger';
                                    
                                    $badge_statut = 'secondary';
                                    if ($et['statut'] == 'Admis') $badge_statut = 'success';
                                    elseif ($et['statut'] == 'Ajourné') $badge_statut = 'warning';
                                    elseif ($et['statut'] == 'Exclu') $badge_statut = 'danger';
                                ?>
                                <tr data-statut="<?= $et['statut'] ?>">
                                    <td><small><?= htmlspecialchars($et['matricule']) ?></small></td>
                                    <td><strong><?= htmlspecialchars($et['prenom'] . ' ' . $et['nom']) ?></strong></td>
                                    <td><?= htmlspecialchars($et['nom_classe']) ?></td>
                                    <td><span class="badge bg-info"><?= htmlspecialchars($et['nom_niveau']) ?></span></td>
                                    <td>
                                        <span class="badge bg-<?= $badge_moyenne ?>">
                                            <?= $et['moyenne'] ? number_format($et['moyenne'], 2) : '00' ?>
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

