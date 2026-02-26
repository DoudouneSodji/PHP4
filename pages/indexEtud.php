<?php 
/** CRUD : Ajouter, Lister, Modifier, Supprimer */
?>

<h1 class="text-center mb-4">Gestion des Étudiants</h1>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php 
            if ($_GET['success'] == 'ajout') echo "Étudiant inscrit !";
            if ($_GET['success'] == 'modification') echo "Étudiant modifié !";
            if ($_GET['success'] == 'suppression') echo "Étudiant supprimé !";
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">

    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><?= $etudiant_a_modifier ? "Modifier" : "Inscrire" ?> un étudiant</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="Traitement/action.php">
                    <input type="hidden" name="a_faire" value="<?= $etudiant_a_modifier ? 'modifier' : 'ajouter' ?>">
                    <?php if ($etudiant_a_modifier): ?>
                        <input type="hidden" name="id" value="<?= $etudiant_a_modifier['id_etudiant'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label>Matricule</label>
                        <input type="text" class="form-control bg-light" name="matricule"
                               value="<?= $etudiant_a_modifier ? $etudiant_a_modifier['matricule'] : 'Mat générée' ?>"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label>Prénom</label>
                        <input type="text" class="form-control" name="prenom" required
                               value="<?= $etudiant_a_modifier['prenom'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <label>Nom</label>
                        <input type="text" class="form-control" name="nom" required
                               value="<?= $etudiant_a_modifier['nom'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <label>Date de naissance</label>
                        <input type="date" class="form-control" name="date_naissance"
                               value="<?= $etudiant_a_modifier['date_naissance'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <label>Classe</label>
                        <select class="form-select" name="id_classe" required>
                            <option value="">Choisir une classe</option>
                            <?php foreach ($classes as $cl): ?>
                                <option value="<?= $cl['id_classe'] ?>"
                                    <?= $etudiant_a_modifier && $etudiant_a_modifier['id_classe'] == $cl['id_classe'] ? 'selected' : '' ?>>
                                    <?= $cl['nom_niveau'] ?> - <?= $cl['nom_classe'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success w-100" name="ajoutEtudiant">
                        <?= $etudiant_a_modifier ? "Modifier" : "Inscrire" ?>
                    </button>

                    <?php if ($etudiant_a_modifier): ?>
                        <a href="index.php?page=indexEtud" class="btn btn-secondary w-100 mt-2">Annuler</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

        
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5>Liste des Étudiants (<?= count($etudiants) ?>)</h5>
            </div>
            <div class="card-body p-0">
                <?php if (count($etudiants) > 0): ?>
                    <table class="table table-striped table-bordered table-sm mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Matricule</th>
                                <th>Nom Complet</th>
                                <th>Classe</th>
                                <th>Niveau</th>
                                <th>Moyenne</th>
                                <th style="width:110px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($etudiants as $e): ?>
                                <?php 
                                    $moyenne      = calculerMoyenneEtudiant($e['id_etudiant']);
                                    $badge_color  = 'secondary';
                                    if ($moyenne >= 10)     $badge_color = 'success';
                                    elseif ($moyenne >= 5)  $badge_color = 'warning';
                                    elseif ($moyenne > 0)   $badge_color = 'danger';
                                ?>
                                <tr>
                                    <td><small><?= htmlspecialchars($e['matricule']) ?></small></td>
                                    <td><strong><?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?></strong></td>
                                    <td><?= htmlspecialchars($e['nom_classe']) ?></td>
                                    <td><span class="badge bg-info"><?= htmlspecialchars($e['nom_niveau']) ?></span></td>
                                    <td>
                                        <span class="badge bg-<?= $badge_color ?>">
                                            <?= $moyenne > 0 ? number_format($moyenne, 2) . '/20' : 'Aucune' ?>
                                        </span>
                                    </td>

                                   
                                    <td class="text-nowrap">
                                        <a href="index.php?page=indexEtud&idEtudiantModif=<?= $e['id_etudiant'] ?>"
                                           class="btn btn-sm btn-warning" title="Modifier">
                                            Modifier
                                        </a>

                                        <a href="/gestion_academique/bull.php?id=<?= $e['id_etudiant'] ?>"
                                           class="btn btn-sm btn-primary" target="_blank" title="Bulletin PDF">
                                            Bulletin
                                        </a>

                                        <a href="Traitement/action.php?idEtudiantSup=<?= $e['id_etudiant'] ?>"
                                           class="btn btn-sm btn-danger" title="Supprimer"
                                           onclick="return confirm('Supprimer <?= htmlspecialchars($e['prenom'].' '.$e['nom']) ?> ?')">
                                            Supprimer
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info m-3">Aucun étudiant inscrit.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>